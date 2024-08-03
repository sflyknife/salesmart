<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promotion extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     *     id bigint NOT NULL DEFAULT nextval('smartsale.promotions_id_seq'::regclass),
    name character varying(255) COLLATE pg_catalog."default" NOT NULL,
    description text COLLATE pg_catalog."default" NOT NULL,
    start_at timestamp(0) without time zone NOT NULL,
    end_at timestamp(0) without time zone NOT NULL,
    primary_image_id bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT promotions_pkey PRIMARY KEY (id),
    CONSTRAINT promotions_primary_image_id_foreign FOREIGN KEY (primary_image_id)
        REFERENCES smartsale.images (id) MATCH SIMPLE
        ON UPDATE NO ACTION
        ON DELETE NO ACTION
     */

    protected $fillable = [
        'name',
        'description',
        'start_at',
        'end_at',
        'primary_image_id',
    ];

    public function primaryImage()
    {
        return $this->belongsTo(Image::class, 'primary_image_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_promotion');
    }

}
