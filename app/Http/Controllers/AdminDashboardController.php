<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Complaint;
use App\Models\EmergencyContact;
use App\Models\Group;
use App\Models\GroupPost;
use App\Models\JobListing;
use App\Models\Listing;
use App\Models\Post;
use App\Models\Ride;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            ['label' => 'Members', 'value' => User::where('is_admin', false)->count(), 'route' => route('admin.users.index')],
            ['label' => 'Dashboard posts', 'value' => Post::count(), 'route' => route('admin.content.index', 'posts')],
            ['label' => 'Group posts', 'value' => GroupPost::count(), 'route' => route('admin.content.index', 'group-posts')],
            ['label' => 'Groups', 'value' => Group::count(), 'route' => route('admin.content.index', 'groups')],
            ['label' => 'Buy & Sell listings', 'value' => Listing::count(), 'route' => route('admin.content.index', 'listings')],
            ['label' => 'Jobs', 'value' => JobListing::count(), 'route' => route('admin.content.index', 'jobs')],
            ['label' => 'Rides', 'value' => Ride::count(), 'route' => route('admin.content.index', 'rides')],
            ['label' => 'Open blood requests', 'value' => BloodRequest::where('status', 'open')->count(), 'route' => route('admin.content.index', 'blood')],
            ['label' => 'Emergency contacts', 'value' => EmergencyContact::count(), 'route' => route('emergency.index')],
        ];

        $complaintCounts = [
            'pending' => Complaint::where('status', 'pending')->count(),
            'solved' => Complaint::where('status', 'solved')->count(),
            'not_solved' => Complaint::where('status', 'not_solved')->count(),
        ];

        $latestComplaints = Complaint::with('user')->where('status', 'pending')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'complaintCounts', 'latestComplaints'));
    }
}
