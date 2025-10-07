<?php
require 'vendor/autoload.php';

$faker = Faker\Factory::create();

echo "<h2>🎲 Generirani lažni podaci</h2>";
echo "Ime i prezime: " . $faker->name() . "<br>";
echo "Email: " . $faker->email() . "<br>";
echo "Adresa: " . $faker->address() . "<br>";
echo "Broj mobitela: " . $faker->phoneNumber() . "<br>";
echo "Zemlja: " . $faker->country() . "<br>";