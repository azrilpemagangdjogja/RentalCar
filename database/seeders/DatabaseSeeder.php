<?php

namespace Database\Seeders;

use App\Models\ApprovalMitraIdentity;
use App\Models\MitraIdentity;
use App\Models\RentalTime;
use App\Models\User;
use App\Models\VehicleDocument;
use App\Models\VehicleTransmission;
use App\Models\VehicleType;
use App\Models\Vehicle;
use App\Models\Pickuplocation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admins',
            'email' => 'testadmin@example.com',
            'password'=> bcrypt('12345678'),
            'role'=> 'Admin',
            'telp'=> '08993448282',
            'mitra_status'=> 'Unverified',
            'last_login_at' => now(),
        ]);

        User::create([
            'name' => 'Superadmins',
            'email' => 'testsuperadmin@example.com',
            'password'=> bcrypt('12345678'),
            'role'=> 'Superadmin',
            'telp'=> '08993448283',
            'mitra_status'=> 'Unverified',
            'last_login_at' => now(),
        ]);

        User::create([
            'name' => 'Costumers',
            'email' => 'testcostumer@example.com',
            'password'=> bcrypt('12345678'),
            'profile'=> 'profiles/QvJD17Yp9CC7SDfBpZIPSwIAd8je4KQ9hPB5yT8I.jpg',
            'role'=> 'User',
            'telp'=> '08763448282',
            'mitra_status'=> 'Verified',
            'last_login_at' => now(),
        ]);

        $user3 = User::where('id', 3)->first();

        MitraIdentity::create([
            'user_id' => 3,
            'nik' => '1234567890123456',
            'full_name' => 'PPP AN KURA',
            'ktp_photo' => 'mitra_identities/ktp_photos/uQFtJvlExOrI3XlyIN5GHpLX0EFeFH8nCzkguiqI.jpg',
            'email' => $user3->email,
            'telp' => $user3->telp,
        ]);

       

        User::create([
            'name' => 'Test',
            'email' => 'test@example.com',
            'password'=> bcrypt('12345678'),
            'role'=> 'User',
            'telp'=> '08393448283',
            'mitra_status'=> 'Unverified',
            'last_login_at' => now(),
        ]);

        User::create([
            'name' => 'Test2',
            'email' => 'test2@example.com',
            'password'=> bcrypt('12345678'),
            'role'=> 'User',
            'telp'=> '08393148283',
            'mitra_status'=> 'Unverified',
            'last_login_at' => now(),
        ]);

        User::create([
            'name' => 'Test3',
            'email' => 'test3@example.com',
            'password'=> bcrypt('12345678'),
            'role'=> 'User',
            'telp'=> '08393458283',
            'mitra_status'=> 'Unverified',
            'last_login_at' => now(),
        ]);

        User::create([
            'name' => 'StaffTest',
            'email' => 'staff@example.com',
            'password'=> bcrypt('12345678'),
            'role'=> 'Staff',
            'telp'=> '083934512787',
            'mitra_status'=> 'Unverified',
            'last_login_at' => now(),
        ]);

        User::create([
            'name' => 'StaffTest1',
            'email' => 'staff1@example.com',
            'password'=> bcrypt('12345678'),
            'role'=> 'Staff',
            'telp'=> '083934912787',
            'mitra_status'=> 'Unverified',
            'last_login_at' => now(),
        ]);

        User::create([
            'name' => 'StaffTest2',
            'email' => 'staff2@example.com',
            'password'=> bcrypt('12345678'),
            'role'=> 'Staff',
            'telp'=> '081934912787',
            'mitra_status'=> 'Unverified',
            'last_login_at' => now(),
        ]);

        VehicleTransmission::create([
            'name' => 'Manual',
            'description' => 'Transmisi manual',
            'status' => 'Active',
        ]);

        VehicleTransmission::create([
            'name' => 'Automatic',
            'description' => 'Transmisi otomatis',
            'status' => 'Active',
        ]);

        VehicleType::create([
            'name' => 'Mobil',
            'description' => 'Roda empat',
            'status' => 'Active',
        ]);

        VehicleType::create([
            'name' => 'Motor',
            'description' => 'Roda dua',
            'status' => 'Active',
        ]);

        RentalTime::create([
            'day' => '1',
            'description' => 'Sewa kendaraan selama 1 hari',
            'status' => 'Active',
        ]);

        RentalTime::create([
            'day' => '2',
            'description' => 'Sewa kendaraan selama 2 hari',
            'status' => 'Active',
        ]);

        // ApprovalMitraIdentity::create([
        //     'applicant_id' => 3,
        //     'mitra_identity_id' => 1,
        //     'nik' => '1234567890123456',
        //     'full_name' => 'Test User',
        //     'ktp_photo' => 'ktp_photo.jpg',
        //     'email' => 'testcostumer@example.com',
        //     'status' => 'Pending',
        // ]);

        PickupLocation::create([
            'name' => 'Bandung',
            'address' => 'Jl. Raya Bandung No. 1',
            'latitude' => '-6.914744',
            'longitude' => '107.609810',
            'description' => 'Depan Mall Bandung Indah Plaza',
            'status' => 'Active',
            'max_vehicle' => 10,
            'storage_enabled' => 'Enable',
        ]);

        PickupLocation::create([
            'name' => 'Jakarta',
            'address' => 'Jl. Raya Jakarta No. 1',
            'latitude' => '-6.208763',
            'longitude' => '106.845599',
            'description' => 'Depan Mall Grand Indonesia',
            'status' => 'Active',
            'max_vehicle' => 10,
            'storage_enabled' => 'Enable',
        ]);

        PickupLocation::create([
            'name' => 'Surabaya',
            'address' => 'Jl. Raya Surabaya No. 1',
            'latitude' => '-7.257472',
            'longitude' => '112.752088',
            'description' => 'Depan Mall Tunjungan Plaza',
            'status' => 'Active',
            'max_vehicle' => 10,
            'storage_enabled' => 'Enable',
        ]);

        PickupLocation::create([
            'name' => 'Yogyakarta',
            'address' => 'Jl. Raya Yogyakarta No. 1',
            'latitude' => '-7.797068',
            'longitude' => '110.370529',
            'description' => 'Depan Mall Malioboro',
            'status' => 'Active',
            'max_vehicle' => 10,
            'storage_enabled' => 'Disable',
        ]);

         Vehicle::create([
            'owner_id' => 3,
            'brand' => 'Labo',
            'model' => 'Ferra',
            'year' => 2020,
            'color' => 'Hitam',
            'description' => 'Mobil keluarga yang nyaman',
            'seats' => 4,
            'pickup_location_id' => 1,
            'deposit_amount' => 1000000,
            'price_amount' => 500000,
            'plate_number' => 'B 1234 ABC',
            'engine_capacity' => '3200 cc',
            'fuel_type' => 'Bensin',
            'transmission_id' => 1,
            'type_id' => 1,
            'profile' => 'vehicle_profiles/0ENXLzM88PYpT0j9FmgLJekDsQOnAqniShIKsH4I.jpg',
        ]);
         Vehicle::create([
            'owner_id' => 3,
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'year' => 2020,
            'color' => 'Hitam',
            'description' => 'Mobil sport yang nyaman',
            'seats' => 4,
            'pickup_location_id' => 2,
            'deposit_amount' => 1000000,
            'price_amount' => 500000,
            'plate_number' => 'B 1234 ARC',
            'engine_capacity' => '3200 cc',
            'fuel_type' => 'Bensin',
            'transmission_id' => 1,
            'type_id' => 1,
            'profile' => 'vehicle_sidetoside/Odv9BJinoJrwCDrDNjWxLMjHPpdLlKLJSekq0Nsv.jpg',
        ]);
         Vehicle::create([
            'owner_id' => 3,
            'brand' => 'BMX',
            'model' => 'Type 2',
            'year' => 2020,
            'color' => 'Hitam',
            'description' => 'Motor sport yang nyaman',
            'seats' => 4,
            'pickup_location_id' => 3,
            'deposit_amount' => 1000000,
            'price_amount' => 500000,
            'plate_number' => 'B 1234 ABK',
            'engine_capacity' => '3200 cc',
            'fuel_type' => 'Bensin',
            'transmission_id' => 1,
            'type_id' => 2,
            'profile' => 'vehicle_sidetoside/omxoZn6rha0kLAdx3ll41Jq4iplR2Vq8r8SlTqSk.jpg',
        ]);
         Vehicle::create([
            'owner_id' => 3,
            'brand' => 'Alphard',
            'model' => 'Type 2',
            'year' => 2025,
            'color' => 'Putih',
            'description' => 'Mobil keluarga yang nyaman',
            'seats' => 6,
            'pickup_location_id' => 4,
            'deposit_amount' => 1000000,
            'price_amount' => 500000,
            'plate_number' => 'B 1234 RBC',
            'engine_capacity' => '3200 cc',
            'fuel_type' => 'Bensin',
            'transmission_id' => 2,
            'type_id' => 1,
            'profile' => 'vehicle_sidetoside/zZjWUTJ27Pm8TQA6u2QPnoRQ3yIPAOLlN6rqxPiw.jpg',
        ]);
         Vehicle::create([
            'owner_id' => 3,
            'brand' => 'Pagani',
            'model' => 'Series 2',
            'year' => 2020,
            'color' => 'Hitam',
            'description' => 'Mobil sport yang nyaman',
            'seats' => 4,
            'pickup_location_id' => 1,
            'deposit_amount' => 1000000,
            'price_amount' => 500000,
            'plate_number' => 'B 1234 AKP',
            'engine_capacity' => '3200 cc',
            'fuel_type' => 'Bensin',
            'transmission_id' => 1,
            'type_id' => 1,
            'profile' => 'odometer-photo/QcyHPF0yuKPS1dNq3YjcKPkVWtASa5EMKLGCHY3M.jpg',
        ]);
        //  Vehicle::create([
        //     'owner_id' => 3,
        //     'brand' => 'Ferrari',
        //     'model' => 'Type 2',
        //     'year' => 2020,
        //     'color' => 'qwerty',
        //     'description' => 'Mobil keluarga yang nyaman',
        //     'seats' => 4,
        //     'deposit_amount' => 1000000,
        //     'price_amount' => 500000,
        //     'plate_number' => 'B 1234 ABL',
        //     'engine_capacity' => '3200 cc',
        //     'fuel_type' => 'Bensin',
        //     'transmission_id' => 1,
        //     'type_id' => 1,
        //     'profile' => 'selfie-photo/KIOeRShSRTJnaitz3W0ISJfSdpt1iw1FxnF6mWxa.jpg',
        // ]);

        VehicleDocument::create([
            'vehicle_id' => 1,
            'stnk_photo' => 'stnk-photo/kWu4BlfiChvUCf7CIC0seUBWdoIocIn7LxZU6rON.jpg',
            'front_photo' => 'vehicle_sidetoside/v8OwNBuAx1AqWNtaA8NgIaRWlo5bbjUb6bKSkBJq.jpg',
            'left_photo' => 'vehicle_sidetoside/omxoZn6rha0kLAdx3ll41Jq4iplR2Vq8r8SlTqSk.jpg',
            'right_photo' => 'vehicle_sidetoside/Odv9BJinoJrwCDrDNjWxLMjHPpdLlKLJSekq0Nsv.jpg',
            'back_photo' => 'vehicle_sidetoside/zZjWUTJ27Pm8TQA6u2QPnoRQ3yIPAOLlN6rqxPiw.jpg',
            'selfie_photo' => 'selfie-photo/KIOeRShSRTJnaitz3W0ISJfSdpt1iw1FxnF6mWxa.jpg',
            'chassis_photo' => 'chassis-photo/ZKSjIXApsyK3MtfahEQTj4kOp0Zfo0XLcOaZYC7P.jpg',
            'odometer_photo' => 'odometer-photo/QcyHPF0yuKPS1dNq3YjcKPkVWtASa5EMKLGCHY3M.jpg',
            'stnk_due_date' => '2030-08-21',
        ]);
        VehicleDocument::create([
            'vehicle_id' => 2,
            'stnk_photo' => 'stnk-photo/kWu4BlfiChvUCf7CIC0seUBWdoIocIn7LxZU6rON.jpg',
            'front_photo' => 'vehicle_sidetoside/v8OwNBuAx1AqWNtaA8NgIaRWlo5bbjUb6bKSkBJq.jpg',
            'left_photo' => 'vehicle_sidetoside/omxoZn6rha0kLAdx3ll41Jq4iplR2Vq8r8SlTqSk.jpg',
            'right_photo' => 'vehicle_sidetoside/Odv9BJinoJrwCDrDNjWxLMjHPpdLlKLJSekq0Nsv.jpg',
            'back_photo' => 'vehicle_sidetoside/zZjWUTJ27Pm8TQA6u2QPnoRQ3yIPAOLlN6rqxPiw.jpg',
            'selfie_photo' => 'selfie-photo/KIOeRShSRTJnaitz3W0ISJfSdpt1iw1FxnF6mWxa.jpg',
            'chassis_photo' => 'chassis-photo/ZKSjIXApsyK3MtfahEQTj4kOp0Zfo0XLcOaZYC7P.jpg',
            'odometer_photo' => 'odometer-photo/QcyHPF0yuKPS1dNq3YjcKPkVWtASa5EMKLGCHY3M.jpg',
            'stnk_due_date' => '2030-08-21',
        ]);
        VehicleDocument::create([
            'vehicle_id' => 3,
            'stnk_photo' => 'stnk-photo/kWu4BlfiChvUCf7CIC0seUBWdoIocIn7LxZU6rON.jpg',
            'front_photo' => 'vehicle_sidetoside/v8OwNBuAx1AqWNtaA8NgIaRWlo5bbjUb6bKSkBJq.jpg',
            'left_photo' => 'vehicle_sidetoside/omxoZn6rha0kLAdx3ll41Jq4iplR2Vq8r8SlTqSk.jpg',
            'right_photo' => 'vehicle_sidetoside/Odv9BJinoJrwCDrDNjWxLMjHPpdLlKLJSekq0Nsv.jpg',
            'back_photo' => 'vehicle_sidetoside/zZjWUTJ27Pm8TQA6u2QPnoRQ3yIPAOLlN6rqxPiw.jpg',
            'selfie_photo' => 'selfie-photo/KIOeRShSRTJnaitz3W0ISJfSdpt1iw1FxnF6mWxa.jpg',
            'chassis_photo' => 'chassis-photo/ZKSjIXApsyK3MtfahEQTj4kOp0Zfo0XLcOaZYC7P.jpg',
            'odometer_photo' => 'odometer-photo/QcyHPF0yuKPS1dNq3YjcKPkVWtASa5EMKLGCHY3M.jpg',
            'stnk_due_date' => '2030-08-21',
        ]);
        VehicleDocument::create([
            'vehicle_id' => 4,
            'stnk_photo' => 'stnk-photo/kWu4BlfiChvUCf7CIC0seUBWdoIocIn7LxZU6rON.jpg',
            'front_photo' => 'vehicle_sidetoside/v8OwNBuAx1AqWNtaA8NgIaRWlo5bbjUb6bKSkBJq.jpg',
            'left_photo' => 'vehicle_sidetoside/omxoZn6rha0kLAdx3ll41Jq4iplR2Vq8r8SlTqSk.jpg',
            'right_photo' => 'vehicle_sidetoside/Odv9BJinoJrwCDrDNjWxLMjHPpdLlKLJSekq0Nsv.jpg',
            'back_photo' => 'vehicle_sidetoside/zZjWUTJ27Pm8TQA6u2QPnoRQ3yIPAOLlN6rqxPiw.jpg',
            'selfie_photo' => 'selfie-photo/KIOeRShSRTJnaitz3W0ISJfSdpt1iw1FxnF6mWxa.jpg',
            'chassis_photo' => 'chassis-photo/ZKSjIXApsyK3MtfahEQTj4kOp0Zfo0XLcOaZYC7P.jpg',
            'odometer_photo' => 'odometer-photo/QcyHPF0yuKPS1dNq3YjcKPkVWtASa5EMKLGCHY3M.jpg',
            'stnk_due_date' => '2030-08-21',
        ]);
        VehicleDocument::create([
            'vehicle_id' => 5,
            'stnk_photo' => 'stnk-photo/kWu4BlfiChvUCf7CIC0seUBWdoIocIn7LxZU6rON.jpg',
            'front_photo' => 'vehicle_sidetoside/v8OwNBuAx1AqWNtaA8NgIaRWlo5bbjUb6bKSkBJq.jpg',
            'left_photo' => 'vehicle_sidetoside/omxoZn6rha0kLAdx3ll41Jq4iplR2Vq8r8SlTqSk.jpg',
            'right_photo' => 'vehicle_sidetoside/Odv9BJinoJrwCDrDNjWxLMjHPpdLlKLJSekq0Nsv.jpg',
            'back_photo' => 'vehicle_sidetoside/zZjWUTJ27Pm8TQA6u2QPnoRQ3yIPAOLlN6rqxPiw.jpg',
            'selfie_photo' => 'selfie-photo/KIOeRShSRTJnaitz3W0ISJfSdpt1iw1FxnF6mWxa.jpg',
            'chassis_photo' => 'chassis-photo/ZKSjIXApsyK3MtfahEQTj4kOp0Zfo0XLcOaZYC7P.jpg',
            'odometer_photo' => 'odometer-photo/QcyHPF0yuKPS1dNq3YjcKPkVWtASa5EMKLGCHY3M.jpg',
            'stnk_due_date' => '2030-08-21',
        ]);
        // VehicleDocument::create([
        //     'vehicle_id' => 6,
        //     'stnk_photo' => 'stnk-photo/kWu4BlfiChvUCf7CIC0seUBWdoIocIn7LxZU6rON.jpg',
        //     'front_photo' => 'vehicle_sidetoside/v8OwNBuAx1AqWNtaA8NgIaRWlo5bbjUb6bKSkBJq.jpg',
        //     'left_photo' => 'vehicle_sidetoside/omxoZn6rha0kLAdx3ll41Jq4iplR2Vq8r8SlTqSk.jpg',
        //     'right_photo' => 'vehicle_sidetoside/Odv9BJinoJrwCDrDNjWxLMjHPpdLlKLJSekq0Nsv.jpg',
        //     'back_photo' => 'vehicle_sidetoside/zZjWUTJ27Pm8TQA6u2QPnoRQ3yIPAOLlN6rqxPiw.jpg',
        //     'selfie_photo' => 'selfie-photo/KIOeRShSRTJnaitz3W0ISJfSdpt1iw1FxnF6mWxa.jpg',
        //     'chassis_photo' => 'chassis-photo/ZKSjIXApsyK3MtfahEQTj4kOp0Zfo0XLcOaZYC7P.jpg',
        //     'odometer_photo' => 'odometer-photo/QcyHPF0yuKPS1dNq3YjcKPkVWtASa5EMKLGCHY3M.jpg',
        //     'stnk_due_date' => '2030-08-21',
        // ]);

        // pickuplocation::create([
        //     'name' => 'Bali',
        //     'address' => 'Jl. Raya Bali No. 1',
        //     'latitude' => '-8.409518',
        //     'longitude' => '115.188919',
        //     'description' => 'Depan Mall Beachwalk',
        //     'status' => 'Active',
        //     'max_vehicle' => 10,
        //     'storage_enabled' => 'Enable',
        // ]);
    }
}
