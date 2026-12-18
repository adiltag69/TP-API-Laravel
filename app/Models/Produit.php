<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Produit extends Model
{
	use HasFactory, Notifiable;

	protected $table = 'produits';
	public $timestamps = false;

	protected $casts = [
		'prix' => 'float',
		'tva' => 'float'
	];

	protected $fillable = [
		'nom',
		'description',
		'lien_image',
		'prix',
		'tva'
	];

	public function commandes()
	{
		return $this->hasMany(Commande::class, 'id_produit');
	}
}
