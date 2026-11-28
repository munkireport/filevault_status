<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Filevault_status_model::class, function (Faker\Generator $faker) {
    $user = $faker->randomElement(['demo', 'labadmin', 'office']);
    $guid = $faker->uuid;

    return [
        'filevault_status' => $faker->randomElement(['On', 'Off']),
        'filevault_users' => $user . ',' . $guid,
        'auth_restart_support' => $faker->randomElement(['True', 'False']),
        'fv_master_keychain' => $faker->randomElement(['True', 'False']),
        'has_institutional_recovery_key' => $faker->randomElement(['True', 'False']),
        'has_personal_recovery_key' => $faker->randomElement(['True', 'False']),
        'using_recovery_key' => $faker->randomElement(['True', 'False']),
        'conversion_percent' => $faker->numberBetween(0, 100),
        'bytes_converted' => $faker->numberBetween(0, 500000000000),
        'volume_size' => $faker->numberBetween(250000000000, 2000000000000),
        'conversion_state' => $faker->randomElement(['Complete', 'Converting', 'Decrypting']),
        'fv_progress_status' => $faker->randomElement(['', 'Complete', 'In Progress']),
        'device_identifier' => 'disk3s1',
        'pvdeviceid' => 'disk3',
        'volume_name' => 'Macintosh HD - Data',
        'lvf_uuid' => $faker->uuid,
        'lvg_uuid' => $faker->uuid,
        'pv_uuid' => $faker->uuid,
        'uuid' => $faker->uuid,
        'crypto_users' => json_encode([
            [
                'user_name' => $user,
                'user_guid' => $guid,
                'user_type' => 'Local Open Directory User',
            ],
        ]),
        'deferral_info' => json_encode([]),
        'bootstraptoken_supported' => $faker->randomElement(['True', 'False']),
        'bootstraptoken_escrowed' => $faker->randomElement(['True', 'False']),
    ];
});
