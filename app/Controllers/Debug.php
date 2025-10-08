<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Debug extends Controller
{
    public function profiles()
    {
        $db = \Config\Database::connect();
        
        // Check database connection
        try {
            $db->initialize();
            $db->connect();
            echo "Database connection successful!<br><br>";
            
            // Get profiles with images
            $query = $db->query("SELECT id, visibility, image FROM create_profile WHERE image IS NOT NULL AND image != ''");
            $profiles = $query->getResult();
            
            echo "Found " . count($profiles) . " profiles with images:<br><br>";
            
            foreach ($profiles as $profile) {
                echo "ID: {$profile->id}, Visibility: {$profile->visibility}, Image: {$profile->image}<br>";
                
                // Check if image exists in various locations
                $paths = [
                    'public/uploads/profiles/' => FCPATH . 'public/uploads/profiles/' . $profile->image,
                    'uploads/profiles/' => FCPATH . 'uploads/profiles/' . $profile->image,
                    'public/uploads/profile_images/' => FCPATH . 'public/uploads/profile_images/' . $profile->image,
                    'public/frontend/assets/images/profiles/' => FCPATH . 'public/frontend/assets/images/profiles/' . $profile->image
                ];
                
                foreach ($paths as $label => $path) {
                    $exists = file_exists($path) ? '✅' : '❌';
                    echo "- {$exists} {$label}{$profile->image}<br>";
                }
                
                echo "<br>";
            }
            
        } catch (\Exception $e) {
            echo "Database connection failed: " . $e->getMessage();
        }
    }
}
