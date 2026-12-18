<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlantRequest;
use App\Http\Requests\UpdatePlantRequest;
use App\Http\Resources\PlantResource;
use App\Models\Plant;

class PlantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PlantResource::collection(Plant::latest()->get());   // 200
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePlantRequest $request)
    {
        $plant = Plant::create($request->validated());

        return (new PlantResource($plant))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Plant $plant)
    {
        return new PlantResource($plant);                           // 200 / 404
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePlantRequest $request, Plant $plant)
    {
        $plant->update($request->validated());

        return new PlantResource($plant);                           // 200
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plant $plant)
    {
        $plant->delete();

        return response()->noContent();                             // 204
    }
}
