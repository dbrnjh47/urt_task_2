<?php

namespace App\Models;

class User
{
  public int $id;
  public string $name;
  public ?string $image;
  public ?string $description;
  const PATH = "/public/assets/user/avatar/";

  public function __construct(int $id, string $name, ?string $image = null, ?string $description = null)
  {
    $this->id = $id;
    $this->name = $name;
    $this->image = $image;
    $this->description = $description;
  }

  public function getAvatarPathAttribute()
  {
    if(!$this->image){return null;}
    $path = self::PATH.$this->image;
    if(!file_exists(ROOT_PATH.$path)){return null;}
    return $path;
  }
}
