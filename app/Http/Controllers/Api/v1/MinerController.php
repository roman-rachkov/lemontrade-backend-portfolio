<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MinerResource;
use App\Jobs\MiningInJob;
use App\Models\Miner;
use App\Models\User;
use App\Service\MiningPool;
use Illuminate\Http\Request;

class MinerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * //     * @return \Illuminate\Http\Resources\Json\JsonResource
     */
    public function index()
    {
        // NDA: hierarchical account listing omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Resources\Json\JsonResource
     */
    public function update(Request $request, $day)
    {
        // NDA: account distribution workflow omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
