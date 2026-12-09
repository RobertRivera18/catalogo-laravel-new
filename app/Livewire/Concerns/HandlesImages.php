<?php

namespace App\Livewire\Concerns;

use App\Support\ImageStore;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Lógica del componente <x-admin.image-input>: subir (se comprimen a WebP), pegar URL, quitar y reordenar.
 * El componente define getImages($key) y setImages($key, $list).
 */
trait HandlesImages
{
    public array $uploads = [];

    public array $urlInputs = [];

    abstract protected function getImages(string $key): array;

    abstract protected function setImages(string $key, array $list): void;

    protected function imageFolder(string $key): string
    {
        return 'products';
    }

    public function updatedUploads($value, $key): void
    {
        $files = is_array($value) ? $value : [$value];
        $this->validate([
            "uploads.$key".(is_array($value) ? '.*' : '') => 'image|max:10240',
        ], [], ["uploads.$key" => 'imagen', "uploads.$key.*" => 'imagen']);

        $paths = [];
        foreach ($files as $f) {
            if ($f instanceof TemporaryUploadedFile) {
                $paths[] = ImageStore::save($f, $this->imageFolder($key));
            }
        }
        unset($this->uploads[$key]);
        $this->setImages($key, [...$this->getImages($key), ...$paths]);
    }

    public function addImageUrl(string $key): void
    {
        $url = trim($this->urlInputs[$key] ?? '');
        if ($url === '') {
            return;
        }
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            $this->addError("urlInputs.$key", 'La URL no es válida.');

            return;
        }
        $this->urlInputs[$key] = '';
        $this->setImages($key, [...$this->getImages($key), $url]);
    }

    public function removeImage(string $key, int $i): void
    {
        $list = $this->getImages($key);
        array_splice($list, $i, 1);
        $this->setImages($key, $list);
    }

    public function moveImage(string $key, int $i, int $d): void
    {
        $list = $this->getImages($key);
        $j = $i + $d;
        if ($j < 0 || $j >= count($list)) {
            return;
        }
        [$list[$i], $list[$j]] = [$list[$j], $list[$i]];
        $this->setImages($key, $list);
    }
}
