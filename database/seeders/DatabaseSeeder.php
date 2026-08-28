<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\GymClass;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        User::create([
            'name' => 'Admin', 'email' => 'admin@gym.com',
            'password' => 'password123', 'role' => 'admin',
        ]);

        $aliUser = User::create([
            'name' => 'Ali Hassan', 'email' => 'ali@gym.com',
            'password' => 'password123', 'role' => 'trainer',
        ]);

        $aliProfile = Trainer::create(['user_id' => $aliUser->id, 'specialization' => 'Cardio', 'bio' => 'Certified cardio coach with 8 years of experience.']);

        $saraUser = User::create([
            'name' => 'Sara Ahmed', 'email' => 'sara@gym.com',
            'password' => 'password123', 'role' => 'trainer',
        ]);
        $saraProfile = Trainer::create(['user_id' => $saraUser->id, 'specialization' => 'Yoga', 'bio' => 'Yoga and flexibility expert.']);

        $omar = User::create([
            'name' => 'Omar Khaled', 'email' => 'omar@gym.com',
            'password' => 'password123', 'role' => 'member',
        ]);

        $mona = User::create([
            'name' => 'Mona Adel', 'email' => 'mona@gym.com',
            'password' => 'password123', 'role' => 'member',
        ]);

        User::create([
            'name' => 'Khaled Samir', 'email' => 'khaled@gym.com',
            'password' => 'password123', 'role' => 'member',
        ]);

        $monthly = SubscriptionPlan::create(['name' => 'Monthly', 'price' => 300, 'duration_days' => 30, 'description' => 'Full gym access for one month.']);

        $quarterly = SubscriptionPlan::create(['name' => 'Quarterly', 'price' => 800, 'duration_days' => 90, 'description' => 'Three months of training with a small discount.']);

        SubscriptionPlan::create(['name' => 'Yearly', 'price' => 2800, 'duration_days' => 365, 'description' => 'Best value: one full year of access.']);

        Subscription::create([
            'member_id' => $omar->id, 'plan_id' => $monthly->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'status' => 'active',
        ]);

        Subscription::create([
            'member_id' => $mona->id, 'plan_id' => $quarterly->id,
            'start_date' => now()->subDays(20)->toDateString(),
            'end_date' => now()->addDays(70)->toDateString(),
            'status' => 'active',
        ]);

        $yoga = GymClass::create([
            'name' => 'Morning Yoga', 'trainer_id' => $saraProfile->id,
            'day' => 'Monday', 'start_time' => '09:00', 'end_time' => '10:00', 'capacity' => 15,
        ]);

        $cardio = GymClass::create([
            'name' => 'HIIT Cardio', 'trainer_id' => $aliProfile->id,
            'day' => 'Wednesday', 'start_time' => '18:00', 'end_time' => '19:00', 'capacity' => 2,
        ]);

        GymClass::create([
            'name' => 'Spinning', 'trainer_id' => $aliProfile->id,
            'day' => 'Friday', 'start_time' => '17:00', 'end_time' => '18:00', 'capacity' => 10,
        ]);

        Booking::create(['member_id' => $omar->id, 'class_id' => $yoga->id, 'status' => 'booked']);
        Booking::create(['member_id' => $mona->id, 'class_id' => $yoga->id, 'status' => 'booked']);
        Booking::create(['member_id' => $omar->id, 'class_id' => $cardio->id, 'status' => 'booked']);

        echo "Seeding done! Login with admin@gym.com / password123\n";
    }
}
