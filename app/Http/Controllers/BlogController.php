<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BlogController extends Controller
{
    private const POSTS = [
        [
            'slug' => 'giving-with-confidence',
            'category' => 'Giving with Confidence',
            'title' => 'A simple guide to giving with confidence',
            'excerpt' => 'A few practical checks can help donors understand where a contribution goes and what confirmation to expect.',
            'published_at' => '2026-11-18',
            'reading_time' => '4 min read',
            'body' => [
                'Before making a contribution, take a moment to review the purpose of the campaign, the organization receiving the funds, and the payment details shown at checkout.',
                'Keep the confirmation and receipt provided after payment. They help you track your contribution and contact support if you have a question.',
                'Clear information and careful record-keeping make giving more confident for everyone involved.',
            ],
        ],
        [
            'slug' => 'annadanam-and-community-care',
            'category' => 'Seva & Community',
            'title' => 'Annadanam: sharing a meal, strengthening a community',
            'excerpt' => 'Food service is a practical expression of care that brings people together around a shared table.',
            'published_at' => '2026-11-10',
            'reading_time' => '3 min read',
            'body' => [
                'Annadanam is the offering and sharing of food. At temples and community spaces, a meal can provide welcome support to visitors, volunteers, and people in need.',
                'Well-run food seva depends on thoughtful planning: safe preparation, clean serving spaces, and reliable supplies. Contributions can help organizers meet those needs.',
                'When supporting a food-service campaign, review its stated purpose and updates so you can understand how the seva is being carried out.',
            ],
        ],
        [
            'slug' => 'caring-for-sacred-heritage',
            'category' => 'Heritage & Preservation',
            'title' => 'Caring for sacred heritage for generations to come',
            'excerpt' => 'Ongoing care, skilled maintenance, and responsible stewardship all help protect historic places.',
            'published_at' => '2026-11-02',
            'reading_time' => '5 min read',
            'body' => [
                'Historic temples are cared for through many small, sustained efforts. Routine inspection and maintenance can help identify issues before they become larger repairs.',
                'Preservation work should respect the character of the place and use appropriate expertise and materials. Clear project plans help supporters understand the work being proposed.',
                'Community participation and transparent updates help keep heritage stewardship accountable and focused on long-term care.',
            ],
        ],
    ];

    public function index(): View
    {
        return view('blog.index', [
            'posts' => self::POSTS,
        ]);
    }

    public function show(string $slug): View
    {
        $post = collect(self::POSTS)->firstWhere('slug', $slug);

        abort_unless($post !== null, 404);

        return view('blog.show', [
            'post' => $post,
        ]);
    }
}
