<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class ProfileRepository
{
    public function get(): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->query('SELECT * FROM profile_settings WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return [
                'site_name' => 'MIHIR PORTFOLIO',
                'full_name' => 'Mihir Raval',
                'professional_title' => 'PHP Developer | Backend Developer | Full Stack Developer',
                'headline' => 'Building Reliable Web Applications with PHP, MySQL & Modern Web Technologies.',
                'short_intro' => 'I enjoy solving programming problems and building practical web applications. I\'m interested in backend engineering, database management and developing reliable web solutions. I\'m continuously developing my skills across frontend and backend technologies.',
                'about_summary' => 'I enjoy solving programming problems and building practical web applications. I\'m interested in backend engineering, database management and developing reliable web solutions. I\'m continuously developing my skills across frontend and backend technologies.',
                'location' => 'Palanpur, Gujarat, India',
                'email' => 'mihiryogurajubhai@gmail.com',
                'phone' => '+91 9586507812',
                'profile_image_path' => '/assets/images/profile-placeholder.svg',
                'meta_description' => 'Portfolio of Mihir Raval — PHP Developer, Backend Developer & Full Stack Developer.',
                'canonical_base_url' => '',
            ];
        }

        return $row;
    }

    public function update(array $data): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE profile_settings SET
                site_name = :site_name,
                full_name = :full_name,
                professional_title = :professional_title,
                headline = :headline,
                short_intro = :short_intro,
                about_summary = :about_summary,
                location = :location,
                email = :email,
                phone = :phone,
                profile_image_path = COALESCE(:profile_image_path, profile_image_path),
                meta_description = :meta_description,
                canonical_base_url = :canonical_base_url
             WHERE id = 1'
        );

        return $stmt->execute([
            ':site_name' => $data['site_name'],
            ':full_name' => $data['full_name'],
            ':professional_title' => $data['professional_title'],
            ':headline' => $data['headline'],
            ':short_intro' => $data['short_intro'],
            ':about_summary' => $data['about_summary'],
            ':location' => $data['location'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':profile_image_path' => $data['profile_image_path'] ?? null,
            ':meta_description' => $data['meta_description'] ?? '',
            ':canonical_base_url' => $data['canonical_base_url'] ?? '',
        ]);
    }
}
