<?php

namespace App\Http\Resources;

use App\Models\backup;
use App\Models\multistore;
use App\Models\permistions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Resources\Json\JsonResource;

class userResorce extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name, 
            'image' => $this->image ? URL::to($this->image) : null,
            'email'  => $this->email,  
            'phoneNumber' => $this->phoneNumber,
            'gender' => $this->gender,
            'country' => $this->country,
            'typeOfWork' => $this->typeOfWork,
            'govenorty' => $this->govenorty,
            'tuft' => $this->tuft,
            'localtion' => $this->localtion,
            'typeOfStation' => $this->typeOfStation,
            'numberOfDevieces' => $this->numberOfDevieces,
            'identification' => $this->identification,
            'addedBy' => $this->addedBy,
            'notes' => $this->notes,
            'expire_at' => $this->expire_at,
            'created_at' => $this->created_at,
            'subscribed_at' => $this->subscribed_at,
            'backup' => backup::where('user_id' , $this->id)->get(),
            'multistore' => multistore::where('user_id' , $this->id)->get(),
            'switches' => permistions::where('user_id' , $this->id)->get(),
        ];
    }
}
