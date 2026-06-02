<?php

namespace App\Actions;

use Illuminate\Http\Request;

class FileUpload
{
  public function __construct(protected Request $request)
  {
  }
  public function handle(string $key, string $path, string $disk = 'public'): ?string
    {

        if ($this->request->hasFile($key)) {
            return $this->request->file($key)->store($path, $disk);
        }

        return null;
    }
}
