<?php

namespace App\Enums;

class GatePassStatus
{
    // WORKFLOW STATUS
    public const PENDING_SUBMISSION = 'PENDING_SUBMISSION';
    public const IN_REVIEW = 'IN_REVIEW';
    public const FINAL_REVIEW = 'FINAL_REVIEW';

    // ENTRY STATUS
    public const APPROVED = 'APPROVED';
    public const PARTIALLY_APPROVED = 'PARTIALLY_APPROVED';
    public const REJECTED = 'REJECTED';

    // GATE 2 STATUS
    public const CHECKED_IN = 'CHECKED_IN';
    public const PARTIALLY_CHECKED_IN = 'PARTIALLY_CHECKED_IN';

    // EXIT STATUS
    public const EXITING = 'EXITING';
    public const PARTIALLY_EXITED = 'PARTIALLY_CHECKED_OUT';
    public const COMPLETED = 'COMPLETED';
}
