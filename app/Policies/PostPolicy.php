<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{

    //Admin duoc quyen lam moi thu
    //Mặc định chạy qua befor khi gọi post policy
    //Khi return true thì dừng không cần check các policy bên dưới vì admin có quyền làm tất cả
    //Còn khi return null thì check các policy bên dưới
    //Còn trả về false thì ngay lập tức  dừng chương trình và báo lỗi 403
    public function before(User $user, string $ability): bool|null
    {
        return $user->is_admin ? true : null;
    }

    /**
     * Determine whether the user can view any models.
     * Ai cũng xem được danh sách
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * Ai cũng xem được được bài đã publish, bài nào chưa publish chỉ tác giả mới xem được
     * Dấu ? là để check xem người dùng đã login  hay chưa
     */
    public function view(?User $user, Post $post): bool
    {
        //chỉ xem được những bài viết đã được đăng hoặc kiểm tra xem user này có phải là chủ nhân của bài viết không
        return $post->is_publish || ($user && $user->id == $post->user_id); // return true
    }

    /**
     * Determine whether the user can create models.
     * Ai cũng xem được những bài đã puclish, bài nào chưa publish chỉ tác giả mới xem được
     * Không cần dấu ? vì chỉ được tạo khi đã login nên không cần check chưa login
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     * chỉ có tác giả chủ bài viết mới được sửa
     */
    public function update(User $user, Post $post): bool
    {
        //check xem id phải là user_id trong bảng post mới được sửa và trả về kiểu boolen true hoac false
        return $user->id === $post->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     * chỉ có tác giả chủ bài viết mới được xóa
     * 
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     * chỉ có tác giả chủ bài viết mới được restore
     * 
     */
    public function restore(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Post $post): bool
    {
        return false;
    }
}
