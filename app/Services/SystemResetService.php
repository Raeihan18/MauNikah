<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\ApplicationDocument;
use App\Models\CoupleProfile;
use App\Models\DocumentVerification;
use App\Models\InvitationAlbum;
use App\Models\InvitationPhoto;
use App\Models\InvitationWish;
use App\Models\MarriageApplication;
use App\Models\MarriageSchedule;
use App\Models\MassWeddingRegistration;
use App\Models\Notification;
use App\Models\OfficiantAssignment;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SystemResetService
{
    /**
     * Get operational data counts across all transactional tables.
     */
    public function getOperationalStats(): array
    {
        return [
            'couple_profiles' => CoupleProfile::count(),
            'marriage_applications' => MarriageApplication::count(),
            'application_documents' => ApplicationDocument::count(),
            'document_verifications' => DocumentVerification::count(),
            'marriage_schedules' => MarriageSchedule::count(),
            'officiant_assignments' => OfficiantAssignment::count(),
            'mass_wedding_registrations' => MassWeddingRegistration::count(),
            'wedding_invitations' => WeddingInvitation::count(),
            'invitation_albums' => InvitationAlbum::count(),
            'invitation_photos' => InvitationPhoto::count(),
            'invitation_wishes' => InvitationWish::count(),
            'notifications' => Notification::count(),
            'activity_logs' => ActivityLog::count(),
        ];
    }

    /**
     * Execute full operational reset while strictly preserving users, roles, and master data.
     */
    public function executeReset(User $superAdmin, ?string $ip = null, ?string $userAgent = null): array
    {
        $statsBefore = $this->getOperationalStats();

        DB::transaction(function () {
            // Disable foreign key checks for clean deletion across relational tables
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // 1. Digital Invitation and Guest interaction tables
            DB::table('invitation_photos')->delete();
            DB::table('invitation_wishes')->delete();
            DB::table('invitation_albums')->delete();
            DB::table('wedding_invitations')->delete();

            // 2. KUA verification, schedules, and officiant assignments
            DB::table('document_verifications')->delete();
            DB::table('application_documents')->delete();
            DB::table('officiant_assignments')->delete();
            DB::table('marriage_schedules')->delete();
            DB::table('mass_wedding_registrations')->delete();

            // 3. Applications and Couple Profiles
            DB::table('marriage_applications')->delete();
            DB::table('couple_profiles')->delete();

            // 4. Notifications & Old Activity Logs
            DB::table('notifications')->delete();
            DB::table('activity_logs')->delete();

            // 5. Reset demo bride & groom user name so they can write their names from scratch
            User::where('email', 'pengantin@maunikah.test')->update(['name' => 'Calon Pengantin']);

            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        });

        // 5. Clean up uploaded storage files
        $this->cleanStorageFiles();

        // 6. Record fresh audit log for the reset action itself
        ActivityLog::create([
            'user_id' => $superAdmin->id,
            'action' => 'SYSTEM_DATA_RESET',
            'module' => 'SYSTEM',
            'description' => 'Mereset seluruh data operasional sistem MauNikah ke kondisi awal.',
            'ip_address' => $ip,
            'user_agent' => $userAgent,
        ]);

        // 7. Clear caches
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
        } catch (\Throwable $e) {
            // Cache clear failure should not prevent reset completion
        }

        return $statsBefore;
    }

    /**
     * Clean physical files in storage disks while preserving directory structure.
     */
    protected function cleanStorageFiles(): void
    {
        // Photos (couple profile groom & bride photos)
        try {
            if (Storage::exists('public/photos')) {
                Storage::deleteDirectory('public/photos');
            }
            if (Storage::disk('public')->exists('photos')) {
                Storage::disk('public')->deleteDirectory('photos');
            }
            Storage::disk('public')->makeDirectory('photos');
        } catch (\Throwable $e) {}

        // Invitation gallery photos
        try {
            if (Storage::exists('public/invitation_gallery')) {
                Storage::deleteDirectory('public/invitation_gallery');
            }
            if (Storage::disk('public')->exists('invitation_gallery')) {
                Storage::disk('public')->deleteDirectory('invitation_gallery');
            }
            Storage::disk('public')->makeDirectory('invitation_gallery');
        } catch (\Throwable $e) {}

        // Private applicant documents
        try {
            if (Storage::exists('private/documents')) {
                Storage::deleteDirectory('private/documents');
            }
            if (Storage::disk('local')->exists('private/documents')) {
                Storage::disk('local')->deleteDirectory('private/documents');
            }
            Storage::disk('local')->makeDirectory('private/documents');
        } catch (\Throwable $e) {}
    }
}
