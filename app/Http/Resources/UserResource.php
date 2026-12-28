<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->full_name,
            'email' => $this->email,
            // NDA: referral relations omitted.
            'miner' => new MinerResource($this->miner),
            'verified' => $this->verified,
            'phone_code' => $this->phone_code,
            'phone' => $this->phone,
            'birthday' => $this->birthday,
            'patronymic' => $this->patronymic,
            'post_index' => $this->post_index,
            'country' => $this->country,
            'state' => $this->state,
            'city' => $this->city,
            'street' => $this->street,
            'house' => $this->house,
            'building' => $this->building,
            'appartaments' => $this->appartaments,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            // NDA: referral identifier omitted.
            'inn' => $this->inn
        ];
    }
}
