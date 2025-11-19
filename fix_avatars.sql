-- Fix existing users who don't have a profile avatar
-- Run this in phpMyAdmin or MySQL command line

UPDATE users 
SET profile_character_url = 'images/avatars/avatar1.png' 
WHERE profile_character_url IS NULL OR profile_character_url = '';
