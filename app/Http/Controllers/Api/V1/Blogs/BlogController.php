<?php

namespace App\Http\Controllers\Api\V1\Blogs;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Traits\HttpResponses;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\BlogResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    use HttpResponses;

    public function blogs(Request $request)
    {
        try {

            $perpage = $request->get('per_page', 10);

            $blogs = Blog::with('author')->latest()->paginate($perpage);

            $data = BlogResource::collection($blogs->items());

            $blogData = [
                'data' => $data,
                'pagination' => [
                    'total' => $blogs->total(),
                    'per_page' => $blogs->perPage(),
                    'current_page' => $blogs->currentPage(),
                    'last_page' => $blogs->lastPage(),
                    'from' => $blogs->firstItem(),
                    'to' => $blogs->lastItem(),
                    'next_page_url' => $blogs->nextPageUrl(),
                    'prev_page_url' => $blogs->previousPageUrl(),
                ]
            ];
            
            return $this->success($blogData, "Blog List", 200);
            
            
        } catch (\Throwable $th) {
            Log::error("Blog List Error", $th->getMessage());
            return $this->error("", "Server Internal Error", 500);
        }
    }

    public function blogCreate(BlogRequest $request)
    {
        try {

            $input = [];
            $input = $request->validated();

            if($request->hasFile('blog_image')){
                $file = $request->file('blog_image');
                $filename = time() .'.'. $file->getClientOriginalExtension();
                $input['blog_image'] = $file->storeAs('blogs', $filename, 'public');
            }

            $input['author_id'] = Auth::user()->id;
            $blog = Blog::create($input);
            $data = new BlogResource($blog);

            return $this->success($data, "Blog Created Successfully", 201);
            
        } catch (\Throwable $th) {
            Log::error("Blog Create Error", $th->getMessage());
            return $this->error("", "Server Internal Error", 500);
        }
    }


    public function blogUpdate(BlogRequest $request, $blogId)
    {
        try {

            $input = [];
            $input = $request->validated();
            $blog = Blog::find($blogId);
            if(!$blog){
                return $this->error("", "Blog Not Found", 404);
            }

            if($request->hasFile("blog_image")){

                if($blog->blog_image){
                    Storage::disk('public')->delete($blog->blog_image);
                }

                $file = $request->file("blog_image");
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $input['blog_image'] = $file->storeAs('blogs', $filename, 'public');
            }

            $blog->update($input);
            $data = new BlogResource($blog);

            return $this->success($data, "Blog Updated Successfully", 200);
            
            
        } catch (\Throwable $th) {
            Log::error("Blog Update Error", $th->getMessage());
            return $this->error("", "Server Internal Error", 500);
        }
    }


    public function blogDelete($blogId)
    {
        try {
            $blog = Blog::find($blogId);
            if(!$blog){
                return $this->error("", "Blog Not Found", 404);
            }

            if($blog->blog_image){
                Storage::disk('public')->delete($blog->blog_image);
            }
            
            $blog->delete();
            return $this->success("", "Blog Deleted Successfully", 200);
            
        } catch (\Throwable $th) {
            Log::error("Blog Delete Error", $th->getMessage());
            return $this->error("", "Server Internal Error", 500);
        }
    }
}
