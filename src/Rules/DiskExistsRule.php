<?php

declare(strict_types=1);

namespace Oneduo\NovaFileManager\Rules;

use Illuminate\Contracts\Validation\Rule;
use Oneduo\NovaFileManager\Http\Requests\BaseRequest;

class DiskExistsRule implements Rule
{
    public ?string $disk = null;

    public function __construct(public ?BaseRequest $request = null)
    {
    }

    public function passes($attribute, $value): bool
    {
        $this->disk = $value;

        // "default" is what FileManagerService::setDisk() calls a custom filesystem
        // (->filesystem(fn ...)). The UI sends it back, e.g. with search requests;
        // the request then uses the custom filesystem, so it is not a disk name.
        if ($this->disk === 'default' && $this->request?->element()?->hasCustomFilesystem()) {
            return true;
        }

        $inFileManagerAvailableDisks = in_array($this->disk, config('nova-file-manager.available_disks'), true);

        $inFilesystemsDisks = array_key_exists($this->disk, config('filesystems.disks'));

        return $this->disk === null || ($inFileManagerAvailableDisks && $inFilesystemsDisks);
    }

    public function message(): string
    {
        return __('nova-file-manager::validation.disk.missing', ['disk' => $this->disk]);
    }
}
