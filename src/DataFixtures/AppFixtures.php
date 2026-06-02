<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Account;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker;
class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create('fr_FR');
        for ($i=0; $i < 20; $i++) { 
            //Créer un objet
            $category = new Category();
            $category->setName($faker->unique()->jobTitle());
            //Persister
            $manager->persist($category);
            }
            
        for ($i=0; $i < 10; $i++) {
            $account = new Account();
            $account->setEmail($faker->unique()->email());
            $account->setRoles(['ROLE_USER']);
            $account->setPassword($faker->password());
            $account->setFirstname($faker->firstName());
            $account->setLastname($faker->lastName());
            $account->setImg($faker->imageUrl(640, 480, 'animals', true));
            $manager->persist($account);
            }
            

        //Sauvegarder en BDD
        $manager->flush();
    }
}
