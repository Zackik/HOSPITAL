<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Patient extends Model
{
    protected string $table = 'patients';
    protected array $fillable = [
        'user_id', 'full_name', 'dob', 'gender', 'phone', 'email', 'address', 'blood_group',
    ];

    /** Simple search across name/phone/email for the patients index page. */
    public function search(string $term): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM patients
             WHERE full_name LIKE :term OR phone LIKE :term OR email LIKE :term
             ORDER BY id DESC"
        );
        $stmt->execute(['term' => "%{$term}%"]);
        return $stmt->fetchAll();
    }
}
