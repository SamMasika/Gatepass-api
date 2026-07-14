<?php

namespace App\Console\Commands;

use App\Models\GatePass;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExpireGatePasses extends Command
{
    protected $signature = 'gatepass:expire';

    protected $description = 'Handle gate pass lifecycle every minute';

    public function handle()
    {
        try {

            $now = Carbon::now();
            $today = $now->toDateString();

            Log::info('Gate pass scheduler started', [
                'datetime' => $now->toDateTimeString(),
            ]);

            $gatePasses = GatePass::with('transactions')
                ->whereNotNull('expiry_at')
                ->get();

            $resetKey = "gatepass_daily_gate1_reset_$today";

            /*
            |--------------------------------------------------------------------------
            | DAILY RESET (RUN ONCE PER DAY)
            |--------------------------------------------------------------------------
            */
            if (!Cache::has($resetKey)) {

                Log::info('Running daily reset: send to Gate 1 + Final Review', [
                    'date' => $today,
                ]);

                GatePass::where('operation_status', '!=', 'EXPIRED')
                    ->where('workflow_status', '!=', 'PENDING_SUBMISSION')
                    ->chunkById(100, function ($passes) {
                        foreach ($passes as $pass) {

                            $pass->update([
                                'workflow_status' => 'FINAL_REVIEW',
                                'current_gate' => 'GATE_1',
                            ]);

                            Log::info('Gate pass reset to Gate 1', [
                                'id' => $pass->id,
                                'pass_number' => $pass->pass_number,
                            ]);
                        }
                    });

                Cache::put($resetKey, true, now()->endOfDay());

                Log::info('Daily Gate 1 reset completed');
            }

            /*
            |--------------------------------------------------------------------------
            | LIFECYCLE PROCESSING
            |--------------------------------------------------------------------------
            */
            foreach ($gatePasses as $pass) {

                DB::beginTransaction();

                Log::info('Processing gate pass', [
                    'id' => $pass->id,
                    'operation_status' => $pass->operation_status,
                    'workflow_status' => $pass->workflow_status,
                ]);

                /*
                |--------------------------------------------------------------------------
                | 1. EXPIRED (HIGHEST PRIORITY)
                |--------------------------------------------------------------------------
                */
                if (
                    $pass->expiry_at &&
                    Carbon::parse($pass->expiry_at)->lessThanOrEqualTo($now)
                ) {

                    if ($pass->operation_status !== 'EXPIRED') {
                        $pass->update([
                            'operation_status' => 'EXPIRED',
                            'current_gate' => null,
                            'workflow_status' => 'COMPLETED',
                        ]);
                    }

                    DB::commit();
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | 2. PENDING SUBMISSION → STAYS PENDING UNTIL EXPIRY
                |--------------------------------------------------------------------------
                */
                if ($pass->workflow_status === 'PENDING_SUBMISSION') {

                    if ($pass->operation_status !== 'PENDING') {
                        $pass->update([
                            'operation_status' => 'PENDING'
                        ]);
                    }

                    DB::commit();
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | 3. ACTIVE WINDOW
                |--------------------------------------------------------------------------
                */
                $currentTime = $now->format('H:i:s');

                if (
                    $pass->time_in &&
                    $pass->time_out &&
                    $currentTime >= $pass->time_in &&
                    $currentTime < $pass->time_out
                ) {

                    if ($pass->operation_status !== 'ACTIVE') {
                        $pass->update([
                            'operation_status' => 'ACTIVE'
                        ]);
                    }

                    DB::commit();
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | 4. CLOSED STATE (DEFAULT)
                |--------------------------------------------------------------------------
                */
                if ($pass->operation_status !== 'CLOSED') {
                    $pass->update([
                        'operation_status' => 'CLOSED'
                    ]);
                }

                DB::commit();
            }

            Log::info('Gate pass scheduler completed');
        } catch (\Exception $e) {

            Log::error('Gate pass scheduler failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            $this->error($e->getMessage());
        }
    }
}
