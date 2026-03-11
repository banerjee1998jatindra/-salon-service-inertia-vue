<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ServiceCategory::truncate();
        // Define the data
        $datas = [
            ['name' => 'Salon at Home','image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAw7ych3tF6XzLX_lqBtfT5-MCXyUwB6POixFRT3xTTHBSx0cU6FMCXPVT2xdC0iX02hTmZnN3YFox-E7rZI6Urma8Yt4ElPOhIR0mWiKAknQeTyuusLvG0G7KvMizr09hEFTc8Bw-7ISBImaSsfhNmExmmoLUiRNWQtJyCXNIUZ1Zqvf8eokilav2nnjoNt7fdwg1cG0DnacGNWfx_UAsbpHslDe9I_-N2q0Jbpw8_iFKCpYLZ2tnNYnF7YgMAkKnX8gwqsoAccyQ','description'=>'Impeccably styled nails that reflect your personal flair.', 'service_heading'=>'Pedicure & Facial Services','service_sub_heading'=>'Explore our range of specialized treatments designed to enhance your natural beauty and provide a relaxing experience.','status' => 1],
            ['name' => 'Bridal Session','image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDw0PXO2Ru17PgO_r8hrLZZMjHhD_94_Bv0QEBRG-64urqK8Jq2KoBDCa4UxOarw7O_93dx-pF6BSbHOdWfXnwCRSmMNQqg9yz17ilsz_HCFMzpty5zgW7g5odGakQNbqaAvSERKnZdkEBKEEOOLGLucrY1DVIhnnpVFi9oHe3OEyGTaOfk6gjluoYlT_CVN5ym59oagBZWU5jin8QnpZuL33qHTS7uXaw1s02OADN8cgqIlQfpeZfUQ5_0SUejipd2OHcskPYf3Gg','service_heading'=>'Pedicure & Facial Services','service_sub_heading'=>'Explore our range of specialized treatments designed to enhance your natural beauty and provide a relaxing experience.','description'=>'Pamper your feet with our rejuvenating pedicure treatments.','status' => 1],
            ['name' => 'Nails','image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDxbT8XI7ATJmZxr9gpTUM2hVqy87XYXXbrf2nNyvtw5xg63f-yKu30ie7dV6RCyz7UeJWVt_WdUHS09WHjT9-p_CmES5vlc2VXyllr1B9JCjgw754ZdEtgr5bH4GxzMeeI6eUty1V00Pa0rnchxpustYwGIOlxHW1UNpR6eURB1fspbwaFRGCuKNYDIYkBPf89zQC7V-mToudV-hDwWzw9-ymhfl9FdCR8Y2c6P5Q_aBAaS2hssVt9OK-N58NYIZerVDn9Mshp2kY','service_heading'=>'Pedicure & Facial Services','service_sub_heading'=>'Explore our range of specialized treatments designed to enhance your natural beauty and provide a relaxing experience.','description'=>'Revitalize your skin with our bespoke facial therapies.','status' => 1],
            ['name' => 'Hair Grooming','image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDxbT8XI7ATJmZxr9gpTUM2hVqy87XYXXbrf2nNyvtw5xg63f-yKu30ie7dV6RCyz7UeJWVt_WdUHS09WHjT9-p_CmES5vlc2VXyllr1B9JCjgw754ZdEtgr5bH4GxzMeeI6eUty1V00Pa0rnchxpustYwGIOlxHW1UNpR6eURB1fspbwaFRGCuKNYDIYkBPf89zQC7V-mToudV-hDwWzw9-ymhfl9FdCR8Y2c6P5Q_aBAaS2hssVt9OK-N58NYIZerVDn9Mshp2kY','service_heading'=>'Pedicure & Facial Services','service_sub_heading'=>'Explore our range of specialized treatments designed to enhance your natural beauty and provide a relaxing experience.','description'=>'Smooth and flawless skin with our professional waxing services.','status' => 1],
            
        ];
        

        // Insert data into the table
        foreach ($datas as $data) {
            ServiceCategory::create($data);
        }
    }
}
