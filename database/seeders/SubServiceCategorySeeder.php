<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SubServiceCategory;

class SubServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SubServiceCategory::truncate();
        // Define the data
        $datas = [
            ['name' => 'Manicure','sub_category_id'=>'1','image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAsBPA4r9MJ-50CmB7clu06sDCeK7xmglVRKFTJp-SJJCugYoxhHCCnVDwCm3WzbRlM8Z0IxbA5P4txv4wCPAYO69WxvPSiLiPby0z2NZO2ifn1F19Q50RZSklKS9T9Zi5lxA0riuACeA488GecCmKSBqixIXB5-pkRQmvMwT4DTcextGE1OvYwXpQLmJzOo4taNr-ojiNmgzmv5yHuKOZarawrJscoMj2tskxxSyieYGhsw1Gf9x2wTYS7wsrYu0vUDBdOG7lbxfDv','description'=>'Classic nail care for a polished look.', 'heading'=>'Facial','sub_heading'=>'Explore our range of specialized treatments designed to enhance your natural beauty and provide a relaxing experience.','status' => 1],
            ['name' => 'Spa Pedicure','sub_category_id'=>'1','image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBipdtm27YLaMYXvQRX8zdY3KB2BFxdN6Vkwh_j_PPq1xUPwVQPzR0fcBJ01V_UGf8DHf9_sWZg8NKvUO0s-me0nSeO9k7ALdueXc_vJY0d0tHWsr_jtzFszMfcHwHnm42KdIhX6yB5PXaSnTl1xwERBGaMWO952appAkj6bblQxcZlvQ6tlQVYMRrB42Cep3y_mgeE0-V_5wJPxshdUXQcd4LatJuX-K0WICNImW0lJJwBfDBCrZxDsU62YfzxeoQJ3YQ_mDnDg9Cp','heading'=>'Pedicure & Facial Services','sub_heading'=>'Explore our range of specialized treatments designed to enhance your natural beauty and provide a relaxing experience.','description'=>'Pamper your feet with our rejuvenating pedicure treatments.','status' => 1],
            ['name' => 'Acne Treatment','sub_category_id'=>'1','image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDlYI7Sy4_MLKaj299ogd3ppoz--TO08CpRqSiWxY41pbo1HVVcQybRF0_1UIBosBPPU-C7adnLmghPfSbU1KXG1LxB_MlOv3SCstZ6XuqUcbSgK0yqaBllnY6jrBn1QyURk7MUqG0wbvQWIGLrxcMJhxAfMgiFTA7RdppoH3-x2umpb2e2yKCbiMasCDvlQgDBMASwX3vEFTurt3oj8Ir_LPl59xzdvelONww53g4y2EVkFhdR9XlPYzpKgU6P0I-XJdwVGZ8dkhyL','heading'=>'Pedicure & Facial Services','sub_heading'=>'Explore our range of specialized treatments designed to enhance your natural beauty and provide a relaxing experience.','description'=>'Revitalize your skin with our bespoke facial therapies.','status' => 1],
            ['name' => 'Deep Cleansing Facial','sub_category_id'=>'1','image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDvaJTMF36gketKUWOqVNunaQi6DqZXPJIfmYaseLu2x0dRZ2DxwUbuSeYyCbbhwyG4vI8vgIQEf-KI_GbYG-MQ5Bdz-ipZEQdaIFKOJvy5ziuK-1hJOts1tX49yoMxMHZJur125cyBSgfmxoQx4K5lQM4QRr34wBrmHYRFqOCdh_7OxQHKxo40XUzv6wFkQG1niioEoVCKcmqWSf8tM4FtDf2fbwO2BwDXByHRBPfp4vm9rzFRhE9phtXI6OnlBJ2cQHXsLy9fWWv9','heading'=>'Pedicure & Facial Services','sub_heading'=>'Explore our range of specialized treatments designed to enhance your natural beauty and provide a relaxing experience.','description'=>'Smooth and flawless skin with our professional waxing services.','status' => 1],
            
        ];
        

        // Insert data into the table
        foreach ($datas as $data) {
            SubServiceCategory::create($data);
        }
    }
}
