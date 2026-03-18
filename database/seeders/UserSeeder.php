<?php


namespace Database\Seeders;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use App\Models\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();
        $users = [ [
            'name'=>'Admin',
            'email'=>'admin@gmail.com',
            'role'=> 'admin',
            'password'=> bcrypt('12345678'),
            
            
         ],
         
     ];
 
     foreach ($users as $key => $user) 
     {
         User::create($user);
     }
 }
    }

