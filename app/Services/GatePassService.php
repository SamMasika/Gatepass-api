<?php

namespace App\Services;

use App\Models\GatePass;
use App\Models\GatePassTransaction;

class GatePassService
{
public function ensureGate(GatePass $gatePass, string $gate)
{
abort_if($gatePass->current_gate !== $gate, 403, 'Invalid gate stage');
}

public function ensureNotExpired(GatePass $gatePass)
{
abort_if($gatePass->operation_status === 'EXPIRED', 403, 'Expired gate pass');
}

public function getTodayTransaction(GatePass $gatePass, $visitorId)
{
return GatePassTransaction::where([
'gate_pass_id' => $gatePass->id,
'visitor_id' => $visitorId,
'transaction_date' => today(),
])->firstOrFail();
}
}
