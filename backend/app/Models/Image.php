<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string|null $title
 * @property string $path
 * @property string $filename
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int|null $uploader_id
 * @property string $targetable_type
 * @property int $targetable_id
 * @property int $size
 * @property-read Model|\Eloquent $targetable
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereFilename($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image wherePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereTargetableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereTargetableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereUploaderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image withoutTrashed()
 * @mixin \Eloquent
 */
class Image extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'path',
        'filename',
        'uploader_id',
        'size',
    ];

    public static function createWithUploadedFile(UploadedFile $file, int $uploaderId, Model $target): ?static
    {
        $path = $file->storePublicly('images');

        if (!$path) {
            return null;
        }

        $image = new Image([
            'filename'    => $file->getClientOriginalName(),
            'path'        => $path,
            'uploader_id' => $uploaderId,
            'size'        => $file->getSize(),
        ]);
        $image->targetable()->associate($target);

        try {
            $image->save();
        } catch (\Exception $e) {
            Storage::delete($path);
            return null;
        }
        return $image;
    }

    public function replaceImageFile(UploadedFile $file): ?string
    {
        $newPath = $file->storePublicly('images');
        if (!$newPath) {
            return null;
        }

        $path           = $this->path;
        $this->path     = $newPath;
        $this->filename = $file->getClientOriginalName();
        $this->size     = $file->getSize();
        $this->save();
        return $path;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function targetable()
    {
        return $this->morphTo();
    }

    public function getSnapshot(): array
    {
        return [
            'id'       => "Image:{$this->id}@" . date('YmdHis', strtotime($this->updated_at->getTimestamp())),
            'title'    => $this->title,
            'path'     => $this->path,
            'filename' => $this->filename,
            'size'     => $this->size,
        ];
    }
}
