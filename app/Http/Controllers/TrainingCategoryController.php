<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\TrainingCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TrainingCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trainingCategories = TrainingCategory::with('mainImage')
            ->get();
        
        foreach ($trainingCategories as $trainingCategory) {
            $trainingCategory->img = $trainingCategory->mainImage ? config('app.url') . '/' . $trainingCategory->mainImage->path : '';
            $trainingCategory->description = substr($trainingCategory->description, 0, 50) . '...';
        }

        return Inertia::render('TrainingCategory', compact('trainingCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(TrainingCategory $trainingCategory)
    {
        $trainingCategory->load('mainImage');

        $trainings = Training::with('mainImage')
            ->where('training_category_id', $trainingCategory->id)
            ->get();

        $trainingCategory->img = $trainingCategory->mainImage ? config('app.url') . '/' . $trainingCategory->mainImage->path : '';

        foreach ($trainings as $training) {
            $training->img = $training->mainImage ? config('app.url') . '/' . $training->mainImage->path : '';
            $training->description = substr($training->description, 0, 50) . '...';
        }

        return Inertia::render('TrainingCategoryDetail', compact('trainingCategory', 'trainings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TrainingCategory $trainingCategory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TrainingCategory $trainingCategory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TrainingCategory $trainingCategory)
    {
        //
    }
}
