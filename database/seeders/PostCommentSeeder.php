<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Comment;
use Hashids\Hashids;
use Faker\Factory as FakerFactory;
use Illuminate\Support\Str;

class PostCommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hashids = new Hashids();
        $faker = FakerFactory::create();

        $users = \App\Models\User::factory(10)->create();


        foreach ($users as $user) {

            //Create notification preferences as default
            $user->notificationPreferences()->create([]);

            $description = $faker->realText(200); // Generate a paragraph with 200 characters

            $jsonString = '{"root":{"children":[{"children":[{"detail":0,"format":0,"mode":"normal","style":"","text":"oirjtio","type":"text","version":1}],"direction":"ltr","format":"","indent":0,"type":"paragraph","version":1}],"direction":"ltr","format":"","indent":0,"type":"root","version":1}}';

            $post = new Post([
                'uid' => $hashids->encodeHex(uniqid()),
                'user_id' => $user->id,
                'description' => $jsonString,
            ]);
            $post->save();

            $comment = new Comment([
                'content' => $faker->sentence(),
                'user_id' => $user->id,
            ]);
            $post->comments()->save($comment);
        }
    }
}
