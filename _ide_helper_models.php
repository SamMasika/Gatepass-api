<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $code
 * @property string|null $description
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePass> $gatePasses
 * @property-read int|null $gate_passes_count
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea query()
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccessArea whereUpdatedAt($value)
 */
	class AccessArea extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePass> $gatePasses
 * @property-read int|null $gate_passes_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Visitor> $visitors
 * @property-read int|null $visitors_count
 * @method static \Illuminate\Database\Eloquent\Builder|Company newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Company newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Company query()
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Company extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $type
 * @property string $pass_number
 * @property int $company_id
 * @property int|null $staff_id
 * @property int|null $visit_purpose_id
 * @property \Illuminate\Support\Carbon $valid_from
 * @property \Illuminate\Support\Carbon $valid_to
 * @property bool $is_multi_day
 * @property string|null $expiry_at
 * @property string|null $time_in
 * @property string|null $time_out
 * @property string|null $contact_person
 * @property string|null $contact_mobile
 * @property string $flow
 * @property string $workflow_status
 * @property string|null $current_gate
 * @property string $operation_status
 * @property int $created_by
 * @property int|null $submitted_by
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon|null $submitted_at
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AccessArea> $accessAreas
 * @property-read int|null $access_areas_count
 * @property-read \App\Models\User|null $approvedBy
 * @property-read \App\Models\Company $company
 * @property-read \App\Models\User $createdBy
 * @property-read mixed $full_name
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePassLog> $logs
 * @property-read int|null $logs_count
 * @property-read \App\Models\Staff|null $staff
 * @property-read \App\Models\User|null $submittedBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePassTransaction> $todayTransactions
 * @property-read int|null $today_transactions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePassTransaction> $transactions
 * @property-read int|null $transactions_count
 * @property-read \App\Models\VisitPurpose|null $visitPurpose
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePassVisitor> $visitors
 * @property-read int|null $visitors_count
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass active()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass approved()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass expired()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass inReview()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass pending()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass query()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereContactMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereContactPerson($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereCurrentGate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereExpiryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereFlow($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereIsMultiDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereOperationStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass wherePassNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereStaffId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereSubmittedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereSubmittedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereTimeIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereTimeOut($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereValidFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereValidTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereVisitPurposeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePass whereWorkflowStatus($value)
 */
	class GatePass extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $gate_pass_id
 * @property int $access_area_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassAccessArea newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassAccessArea newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassAccessArea query()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassAccessArea whereAccessAreaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassAccessArea whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassAccessArea whereGatePassId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassAccessArea whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassAccessArea whereUpdatedAt($value)
 */
	class GatePassAccessArea extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $gate_pass_id
 * @property string $action
 * @property string|null $from_status
 * @property string|null $to_status
 * @property string|null $gate
 * @property int|null $performed_by
 * @property string|null $note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\GatePass $gatePass
 * @property-read \App\Models\User|null $performedBy
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog query()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog whereFromStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog whereGate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog whereGatePassId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog wherePerformedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog whereToStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassLog whereUpdatedAt($value)
 */
	class GatePassLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $gate_pass_id
 * @property int $visitor_id
 * @property \Illuminate\Support\Carbon $transaction_date
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property string $checkin_status
 * @property int|null $checkin_by
 * @property \Illuminate\Support\Carbon|null $checkin_at
 * @property string $checkout_status
 * @property int|null $checkout_by
 * @property \Illuminate\Support\Carbon|null $checkout_at
 * @property string|null $current_gate
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $approver
 * @property-read \App\Models\User|null $checkinUser
 * @property-read \App\Models\User|null $checkoutUser
 * @property-read \App\Models\GatePass $gatePass
 * @property-read bool $is_approved
 * @property-read bool $is_checked_in
 * @property-read bool $is_checked_out
 * @property-read bool $is_inside
 * @property-read \App\Models\GatePassVisitor $visitor
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereCheckinAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereCheckinBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereCheckinStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereCheckoutAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereCheckoutBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereCheckoutStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereCurrentGate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereGatePassId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereTransactionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassTransaction whereVisitorId($value)
 */
	class GatePassTransaction extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $gate_pass_id
 * @property string $first_name
 * @property string|null $middle_name
 * @property string $last_name
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $id_number
 * @property int|null $company_id
 * @property string $approval_status
 * @property int|null $approved_by
 * @property string|null $approved_at
 * @property string|null $rejection_reason
 * @property string|null $current_gate
 * @property string $movement_status
 * @property string|null $checked_in_at
 * @property string|null $checked_out_at
 * @property int|null $checked_in_by
 * @property int|null $checked_out_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $approvedBy
 * @property-read \App\Models\User|null $checkedInBy
 * @property-read \App\Models\User|null $checkedOutBy
 * @property-read \App\Models\Company|null $company
 * @property-read \App\Models\GatePass $gatePass
 * @property-read mixed $full_name
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePassTransaction> $todayTransactions
 * @property-read int|null $today_transactions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePassTransaction> $transactions
 * @property-read int|null $transactions_count
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor approved()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor gate1()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor gate2()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor inside()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor query()
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereApprovalStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereCheckedInAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereCheckedInBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereCheckedOutAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereCheckedOutBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereCurrentGate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereGatePassId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereIdNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereMiddleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereMovementStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereRejectionReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GatePassVisitor whereUpdatedAt($value)
 */
	class GatePassVisitor extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Staff> $staff
 * @property-read int|null $staff_count
 * @method static \Illuminate\Database\Eloquent\Builder|Section newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Section newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Section query()
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereUpdatedAt($value)
 */
	class Section extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $section_id
 * @property string $firstname
 * @property string|null $middlename
 * @property string $lastname
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $position
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $full_name
 * @property-read \App\Models\Section $section
 * @method static \Illuminate\Database\Eloquent\Builder|Staff newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staff newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staff query()
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereFirstname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereLastname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereMiddlename($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereSectionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staff whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Staff extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $current_gate
 * @property string|null $gate_changed_at
 * @property string $first_name
 * @property string|null $middle_name
 * @property string $last_name
 * @property string $phone
 * @property string|null $signature
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property mixed $password
 * @property \Illuminate\Support\Carbon|null $last_login_at
 * @property int $login_count
 * @property string|null $last_login_ip
 * @property int $status
 * @property int|null $section_id
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCurrentGate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereGateChangedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastLoginAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastLoginIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLoginCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereMiddleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereSectionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereSignature($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutRole($roles, $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutTrashed()
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose query()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VisitPurpose withoutTrashed()
 * @mixin \Eloquent
 */
	class VisitPurpose extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GatePass> $gatePasses
 * @property-read int|null $gate_passes_count
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor query()
 * @mixin \Eloquent
 */
	class Visitor extends \Eloquent {}
}

