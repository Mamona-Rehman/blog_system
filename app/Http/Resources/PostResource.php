<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
 
     public function toArray($request): array
     {
         return [
             'id'         => $this->id,
             'title'      => $this->title,
             'content'    => $this->content,
             'status'     => $this->status,
             'user_id'    => $this->user_id,
            //  'created_at' => $this->created_at->toDateTimeString(),
            //  'updated_at' => $this->updated_at->toDateTimeString(),
 
            
             'user' => $this->whenLoaded('user', function () {
                 return [
                     'id'    => $this->user->id,
                     'name'  => $this->user->name,
                     'email' => $this->user->email,
                 ];
             }),
 
            
             'comments_count' => $this->comments_count ?? $this->comments()->count(),
             'comments'       => CommentResource::collection($this->whenLoaded('comments')),
 
             'tags' => $this->whenLoaded('tags', function () {
                 return $this->tags->map(function ($tag) {
                     return [
                         'id'   => $tag->id,
                         'name' => $tag->name,
                     ];
                 });
             }),
         ];
     }
}
