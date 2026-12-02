<?php

/**
 * recuperer la liste des competences depuis fichier json
 * @return array liste des competences
 */
function get_skills() {
    $fichier = __DIR__ . '/data/skills.json';
    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);
    $skills = json_decode($contenu_json, true);
    return is_array($skills) ? $skills : [];
} 

/**
 * recuperer la liste des projets depuis fichier json
 * @return array liste des projets
 */
function get_projects() {
    $fichier = __DIR__ . '/data/projects.json';
    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);
    $projects = json_decode($contenu_json, true);
    return is_array($projects) ? $projects : [];
}

/**
 * Summary of get_status
 * @param mixed $projects
 * @return string
 */
function get_status($projects) {
    if ($projects["disponible"]) 
        return 'finished';

        return 'in progress';

}