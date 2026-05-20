<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use App\Models\Training;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name'       => 'Admin User',
            'email'      => 'admin@fitflow.com',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
            'company'    => 'FitFlow Inc.',
            'job_title'  => 'System Administrator',
        ]);

        // Sample user
        User::create([
            'name'              => 'Juan dela Cruz',
            'email'             => 'juan@example.com',
            'password'          => Hash::make('password'),
            'job_title'         => 'Software Engineer',
            'company'           => 'Tech Corp Philippines',
            'department'        => 'Engineering',
            'fitness_level'     => 'beginner',
            'height_cm'         => 170,
            'weight_kg'         => 72,
            'daily_sitting_hours' => 8,
            'work_start_time'   => '09:00',
            'work_end_time'     => '18:00',
        ]);

        // Sample trainings
        $trainings = [
            [
                'name'               => 'Shoulder Roll & Release',
                'description'        => 'Relieve desk tension with gentle shoulder rolls that loosen tight muscles in your neck, upper back, and shoulders.',
                'instructions'       => "Sit upright in your chair with feet flat on floor\nDrop your shoulders down, away from your ears\nSlowly roll shoulders backward in large circles — 5 times\nReverse direction and roll forward — 5 times\nFinish by squeezing shoulders up to ears, hold 3 seconds, then release",
                'category'           => 'stretch',
                'difficulty'         => 'easy',
                'duration_seconds'   => 60,
                'calories_per_minute'=> 2,
                'thumbnail'          => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=400&q=80',
                'sort_order'         => 1,
            ],
            [
                'name'               => 'Desk Push-Ups',
                'description'        => 'Build upper body strength with standing push-ups using your desk. Great for arms, chest, and core without leaving your workstation.',
                'instructions'       => "Stand facing your desk, about arm's length away\nPlace palms on desk edge, shoulder-width apart\nStep feet back so body forms a diagonal line\nLower chest toward desk by bending elbows\nPush back up to starting position\nRepeat 10–15 times with controlled breathing",
                'category'           => 'strength',
                'difficulty'         => 'moderate',
                'duration_seconds'   => 90,
                'calories_per_minute'=> 5,
                'thumbnail'          => 'https://images.unsplash.com/photo-1616803140344-6682f392e85d?w=400&q=80',
                'sort_order'         => 2,
            ],
            [
                'name'               => '4-7-8 Breathing',
                'description'        => 'A powerful breathing technique that activates your parasympathetic nervous system, reducing stress and improving focus instantly.',
                'instructions'       => "Sit comfortably with your back straight\nExhale completely through your mouth\nClose mouth and inhale through nose for 4 counts\nHold breath for 7 counts\nExhale completely through mouth for 8 counts\nRepeat cycle 4 times",
                'category'           => 'breathing',
                'difficulty'         => 'easy',
                'duration_seconds'   => 120,
                'calories_per_minute'=> 1,
                'thumbnail'          => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=400&q=80',
                'sort_order'         => 3,
            ],
            [
                'name'               => 'Chair Yoga — Seated Twist',
                'description'        => 'Improve spinal mobility and digestion with this gentle seated spinal twist adapted for office chairs.',
                'instructions'       => "Sit at edge of chair, feet flat on floor\nSit tall, elongating your spine\nPlace right hand on left knee, left hand behind you on chair back\nInhale to lengthen spine\nExhale and gently rotate left, looking over left shoulder\nHold for 5 slow breaths\nReturn to center and repeat on opposite side",
                'category'           => 'yoga',
                'difficulty'         => 'easy',
                'duration_seconds'   => 120,
                'calories_per_minute'=> 2,
                'thumbnail'          => 'https://images.unsplash.com/photo-1545205597-3d9d02c29597?w=400&q=80',
                'sort_order'         => 4,
            ],
            [
                'name'               => 'Standing Calf Raises',
                'description'        => 'Improve circulation and strengthen lower legs with simple calf raises you can do right at your desk while taking a standing break.',
                'instructions'       => "Stand behind your chair, holding the backrest for balance\nFeet hip-width apart\nSlowly rise onto the balls of your feet\nHold at the top for 1 second\nSlowly lower back down\nRepeat 15–20 times\nFor a challenge: try single-leg raises",
                'category'           => 'strength',
                'difficulty'         => 'easy',
                'duration_seconds'   => 60,
                'calories_per_minute'=> 4,
                'thumbnail'          => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=400&q=80',
                'sort_order'         => 5,
            ],
            [
                'name'               => 'Neck & Upper Trap Stretch',
                'description'        => 'Melt away neck tension from screen time with this targeted upper trapezius and lateral neck stretch.',
                'instructions'       => "Sit or stand with relaxed posture\nGently tilt right ear toward right shoulder\nPlace right hand lightly on top of head — do not pull\nFeel gentle stretch in left neck and shoulder\nHold for 20–30 seconds with deep breaths\nSlow return head to center\nRepeat on other side",
                'category'           => 'stretch',
                'difficulty'         => 'easy',
                'duration_seconds'   => 90,
                'calories_per_minute'=> 1,
                'thumbnail'          => 'https://images.unsplash.com/photo-1516592673884-4a382d1124c2?w=400&q=80',
                'sort_order'         => 6,
            ],
            [
                'name'               => 'Marching in Place',
                'description'        => 'Get your heart pumping and blood moving with high-knee marching. A quick cardio boost that breaks sedentary patterns.',
                'instructions'       => "Stand with feet hip-width apart\nBring right knee up to hip height while swinging left arm forward\nAlternate legs in a marching motion\nMaintain upright posture, engage core\nPick up pace as you warm up\nAim for a pace that slightly raises your heart rate\nFinish with 30 seconds of slow walking in place",
                'category'           => 'cardio',
                'difficulty'         => 'easy',
                'duration_seconds'   => 120,
                'calories_per_minute'=> 6,
                'thumbnail'          => 'https://images.unsplash.com/photo-1552196563-55cd4e45efb3?w=400&q=80',
                'sort_order'         => 7,
            ],
            [
                'name'               => 'Wall Sit Hold',
                'description'        => 'Build powerful quadriceps and improve core stability with a static wall sit that you can do in any hallway or open wall space.',
                'instructions'       => "Stand with back against a flat wall\nWalk feet out about 2 feet from wall\nSlide down until thighs are parallel to floor\nKnees should be directly above ankles\nKeep back flat against wall\nArms relaxed at sides or crossed on chest\nHold for 30–60 seconds\nSlow slide back up to standing",
                'category'           => 'strength',
                'difficulty'         => 'moderate',
                'duration_seconds'   => 60,
                'calories_per_minute'=> 4,
                'thumbnail'          => 'https://images.unsplash.com/photo-1434682881908-b43d0467b798?w=400&q=80',
                'sort_order'         => 8,
            ],
            [
                'name'               => 'Hip Flexor Doorway Stretch',
                'description'        => 'Counter hours of sitting by opening your hip flexors with this simple doorway lunge stretch. Essential for desk workers.',
                'instructions'       => "Stand in a doorway or beside your desk\nStep right foot forward into a lunge position\nLower left knee gently to floor (use a folded jacket for padding if needed)\nKeep torso upright, hands on right knee\nGently push hips forward until you feel stretch in left hip\nHold for 30 seconds with relaxed breathing\nSwitch sides",
                'category'           => 'stretch',
                'difficulty'         => 'easy',
                'duration_seconds'   => 90,
                'calories_per_minute'=> 2,
                'thumbnail'          => 'https://images.unsplash.com/photo-1600881333168-2ef49b341f30?w=400&q=80',
                'sort_order'         => 9,
            ],
            [
                'name'               => 'Posture Reset — Thoracic Extension',
                'description'        => 'Undo forward head posture and rounded shoulders with this thoracic spine extension that improves posture and reduces back pain.',
                'instructions'       => "Sit in chair, move to edge\nInterlace fingers behind head (elbows wide)\nGently arch back over the top of the chair backrest\nLook up toward ceiling, feel chest opening\nHold for 3 deep breaths\nSlowly return upright\nRepeat 3–5 times",
                'category'           => 'posture',
                'difficulty'         => 'easy',
                'duration_seconds'   => 60,
                'calories_per_minute'=> 1,
                'thumbnail'          => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400&q=80',
                'sort_order'         => 10,
            ],
            [
                'name'               => 'Jump Rope (Imaginary)',
                'description'        => 'No rope needed! Simulate jump rope with wrist rotations for a surprisingly effective cardio burst with minimal space required.',
                'instructions'       => "Stand with feet together, slight knee bend\nRotate both wrists in small forward circles (as if turning rope)\nJump lightly on balls of feet\nStart slow, pick up pace after 20 seconds\nBreathe rhythmically\nFor harder: alternate single-leg hops\nCool down with 15 seconds of slow stepping",
                'category'           => 'cardio',
                'difficulty'         => 'moderate',
                'duration_seconds'   => 90,
                'calories_per_minute'=> 8,
                'thumbnail'          => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400&q=80',
                'sort_order'         => 11,
            ],
            [
                'name'               => 'Box Breathing Focus Reset',
                'description'        => 'The breathing technique used by Navy SEALs and athletes to reset focus and calm the nervous system. Perfect before a big meeting.',
                'instructions'       => "Sit with back straight, feet flat\nClose your eyes or soften your gaze\nExhale fully to empty lungs\nInhale slowly for 4 counts\nHold breath for 4 counts\nExhale slowly for 4 counts\nHold empty lungs for 4 counts\nRepeat cycle 4–6 times",
                'category'           => 'breathing',
                'difficulty'         => 'easy',
                'duration_seconds'   => 120,
                'calories_per_minute'=> 1,
                'thumbnail'          => 'https://images.unsplash.com/photo-1602192509154-0b900ee1f851?w=400&q=80',
                'sort_order'         => 12,
            ],
        ];

        foreach ($trainings as $data) {
            Training::create(array_merge($data, [
                'created_by'         => $admin->id,
                'is_active'          => true,
                'requires_equipment' => false,
                'slug'               => \Illuminate\Support\Str::slug($data['name']),
            ]));
        }
    }
}
