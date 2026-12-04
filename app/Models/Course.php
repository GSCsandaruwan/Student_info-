<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Course
 * 
 * @property int $ID
 * @property string $coursecode
 * @property string $name
 * @property int $credits
 *
 * @package App\Models
 */
class Course extends Model
{
	protected $table = 'course';
	protected $primaryKey = 'ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'ID' => 'int',
		'credits' => 'int'
	];

	protected $fillable = [
		'coursecode',
		'name',
		'credits'
	];
}
