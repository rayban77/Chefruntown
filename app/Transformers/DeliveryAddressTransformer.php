<?php


namespace App\Transformers;

use App\Models\DeliveryAddress;

class DeliveryAddressTransformer
{
    public function transform(DeliveryAddress $address , $short = false, $withImages = false)
    {


        $details = [
            'id' => $address->id,
            'user_id' => $address->user_id,
            'name' => $address->name,
            'apartment_no' => $address->apartment_no,
            'address' => $address->address,
            'zip_code' => $address->zip_code,
            'town' => $address->town,
            'city' => $address->city,
            'state' => $address->state,
            'country' => $address->country,
            'phone' => $address->phone,
            'phone_2' => $address->phone_2,
        ];

        if($short){
            $more = [];
        }
        else{
            $more = [
                // "user" => $regionTrans->transform($address->region),
             ];
        }


         return array_merge($details , $more);

    }

    public function collect($collection ,$short = false, $withImages = false)
    {
        $transformer = new DeliveryAddressTransformer();
        return collect($collection)->map(function ($model) use ($transformer ,$short, $withImages) {
            return $transformer->transform($model ,$short, $withImages);
        });
    }

}
