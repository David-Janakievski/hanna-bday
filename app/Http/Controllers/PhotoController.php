<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function home(){
        return view('home');
    }

    public function camera(){
        return view('camera');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'photos' => ['required', 'array', 'max:10'],
            'photos.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
            'caption' => ['nullable','string','max:500'],
        ]);

        $guest = Guest::findOrFail(
            $request->session()->get('guest_id')
        );

        foreach($validated['photos'] as $image){
            $path = $image->store('photos','public');

            Photo::create([
                'guest_id' => $guest->id,
                'image_path' => $path,
                'caption' => $validated['caption'] ?? null,
            ]);
        }
        return redirect()->route('album')->with('success', 'Сликите се додадени во албумот!');
    }

    public function album(Request $request){
        $sort = $request->query('sort', 'newest');

        $photos= Photo::with('guest');

        if($sort === 'oldest'){
            $photos->oldest();
        }elseif($sort === 'person'){
            $photos->join('guests','photos.guest_id', '=', 'guests.id')
                    ->select('photos.*')
                    ->orderBy('guests.name')
                    ->orderByDesc('photos.created_at');
        }else {
            $photos->latest();
        }

        return view('album', [
            'photos' => $photos->paginate(24)->withQueryString(),
            'sort' => $sort,
        ]);
    }

    public function show(Photo $photo){
        $photo->load('guest');

        return view('photo', compact('photo'));
    }

    public function download(Photo $photo){
        return Storage::disk('public')->download($photo->image_path);
    }
}