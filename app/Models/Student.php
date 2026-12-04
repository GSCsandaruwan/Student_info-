<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Student
 * 
 * @property int $studentid
 * @property string $fullname
 * @property string $email
 * @property string|null $contact
 * @property string|null $course
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Student extends Model
{
	protected $table = 'students';
	protected $primaryKey = 'studentid';

	protected $fillable = [
		'fullname',
		'email',
		'contact',
		'course'
	];
}
