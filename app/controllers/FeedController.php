<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Response;
use App\Models\Post;
use App\Models\Ad;
use App\Models\Story;
use App\Models\Reel;
use App\Models\Notification;
use App\Models\Friendship;

class FeedController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            Response::redirect('/auth/login');
        }

        $postModel = new Post();
        $adModel = new Ad();
        $storyModel = new Story();
        $reelModel = new Reel();
        $notificationModel = new Notification();
        $friendshipModel = new Friendship();

        $userId = Auth::user()['id'];
        $posts = $postModel->feedForUser($userId);
        $ads = $adModel->activeAds();
        $stories = $storyModel->latest();
        $reels = $reelModel->latest();
        $notifications = $notificationModel->forUser($userId);
        $onlineFriends = $friendshipModel->onlineFriends($userId);

        $this->view('feed/index', compact('posts', 'ads', 'stories', 'reels', 'notifications', 'onlineFriends'));
    }
}
