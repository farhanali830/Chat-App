<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Services\FirebaseChatService;
use Illuminate\Support\Facades\Hash;
use Kreait\Firebase\Exception\Auth\EmailExists;

class AdminSeeder extends Seeder
{
    protected $firebaseService;

    public function __construct(FirebaseChatService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    public function run()
    {
        $email = 'admin@chatapp.com';
        $password = 'Password123!';
        $name = 'Admin User';
        $firebaseUid = null;

        $this->command->info("Attempting to create/find Admin user ($email)...");

        try {
            // Try to create in Firebase
            try {
                $firebaseUid = $this->firebaseService->createFirebaseUser([
                    'email' => $email,
                    'password' => $password,
                    'name' => $name,
                ]);
                $this->command->info('Created new Firebase user.');
            } catch (EmailExists $e) {
                // User exists, fetch UID
                $this->command->info('Firebase user already exists. Fetching details...');
                $userRec = $this->firebaseService->getFirebaseUserByEmail($email);
                if ($userRec) {
                    $firebaseUid = $userRec->uid;
                    $this->command->info("Found Firebase UID: $firebaseUid");
                } else {
                    $this->command->error('Could not fetch existing Firebase user.');
                }
            } catch (\Exception $e) {
                // Check if it's the "email exists" error message if not caught by specific exception
                if (str_contains($e->getMessage(), 'EMAIL_EXISTS')) {
                    $this->command->info('Firebase user already exists (generic catch). Fetching details...');
                    $userRec = $this->firebaseService->getFirebaseUserByEmail($email);
                    if ($userRec) {
                        $firebaseUid = $userRec->uid;
                    }
                } else {
                    throw $e;
                }
            }

            if ($firebaseUid) {
                User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => Hash::make($password),
                        'role' => 'admin',
                        'firebase_uid' => $firebaseUid,
                        'is_active' => true,
                        'email_verified_at' => now(),
                    ]
                );
                $this->command->info("Admin seeding completed successfully.");
            } else {
                $this->command->error("Failed to obtain Firebase UID. Admin user not synced.");
            }
        } catch (\Exception $e) {
            $this->command->error('Seeding failed: ' . $e->getMessage());
        }
    }
}
