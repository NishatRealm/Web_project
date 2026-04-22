<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    private function destinations(): array
    {
        return [
            [
                'slug' => 'bali',
                'name' => 'Bali',
                'country' => 'Indonesia',
                'category' => 'Beach Escape',
                'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.8,
                'best_time' => 'April - October',
                'description' => 'A tropical island known for surf beaches, temples, waterfalls, rice terraces, and vibrant nightlife.',
            ],
            [
                'slug' => 'kyoto',
                'name' => 'Kyoto',
                'country' => 'Japan',
                'category' => 'Culture',
                'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.9,
                'best_time' => 'March - May',
                'description' => 'Historic shrines, bamboo forests, tea houses, and a calm city rhythm perfect for a cultural trip.',
            ],
            [
                'slug' => 'swiss-alps',
                'name' => 'Swiss Alps',
                'country' => 'Switzerland',
                'category' => 'Adventure',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.7,
                'best_time' => 'December - February',
                'description' => 'Snowy peaks, scenic trains, alpine villages, and breathtaking hikes all year round.',
            ],
            [
                'slug' => 'istanbul',
                'name' => 'Istanbul',
                'country' => 'Turkey',
                'category' => 'City Break',
                'image' => 'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.6,
                'best_time' => 'April - June',
                'description' => 'A dramatic mix of Europe and Asia with bazaars, mosques, Bosphorus views, and rich food culture.',
            ],
        ];
    }

    public function login() { return view('auth.login'); }
    public function signup() { return view('auth.signup'); }
    public function planner() { return view('planner'); }
    public function chat() { return view('chat'); }
    public function journal() { return view('journal'); }
    public function profile() { return view('profile'); }

    public function explore()
    {
        $destinations = $this->destinations();
        $featured = $destinations[0];
        return view('explore', compact('destinations', 'featured'));
    }

    public function destination(string $slug)
    {
        $destinations = collect($this->destinations());
        $destination = $destinations->firstWhere('slug', $slug) ?? $destinations->first();
        return view('destination', compact('destination'));
    }
}
