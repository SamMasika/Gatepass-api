<?php

namespace App\Imports;

use App\Models\GatePass;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GatePassImport implements ToCollection, WithHeadingRow
{
    protected $userId;
    protected $commonData;

    public function __construct($userId, $commonData)
    {
        $this->userId = $userId;
        $this->commonData = $commonData;
    }

    public function collection(Collection $rows)
    {
        $datePart = now()->format('Ymd');

        // Get last sequence for today
        $lastPass = GatePass::whereDate('created_at', now())
            ->orderBy('id', 'desc')
            ->first();

        $lastSeq = 0;
        if ($lastPass && preg_match('/GP-\d{8}-(\d{3})/', $lastPass->pass_number, $matches)) {
            $lastSeq = (int) $matches[1];
        }

        $rows->each(function ($row) use (&$lastSeq, $datePart) {

            // Only from Excel
            $excelData = [
                'name' => $row['name'] ?? null,
                'phone' => $row['phone'] ?? null,
                'id_number' => $row['id_number'] ?? null,
            ];

            // Merge with common request data
            $data = array_merge($excelData, $this->commonData);

            $validator = Validator::make($data, [
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'id_number' => 'nullable|string|max:50',

                'company_id' => 'required|exists:companies,id',
                'staff_id' => 'required|exists:users,id',
                'purpose' => 'required|string|max:255',
                'valid_from' => 'required|date',
                'valid_to' => 'required|date|after_or_equal:valid_from',
                'time_in' => 'required|date_format:H:i',
                'time_out' => 'required|date_format:H:i|after_or_equal:time_in',
            ]);

            if ($validator->fails()) {
                Log::error('GatePass import row failed', [
                    'row' => $row->toArray(),
                    'errors' => $validator->errors()->toArray()
                ]);
                return;
            }

            // Generate sequential pass number
            $lastSeq++;
            $seqPart = str_pad($lastSeq, 3, '0', STR_PAD_LEFT);
            $passNumber = "GP-{$datePart}-{$seqPart}";

            GatePass::create([
                ...$data,
                'pass_number' => $passNumber,
                'created_by' => $this->userId,
            ]);
        });
    }
}
