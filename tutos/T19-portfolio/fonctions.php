<?php

/**
 * Récupère la liste des compétences depuis le fichier JSON
 * @return array Liste des compétences
 */
function get_skills()
{
    $fichier = __DIR__ . '/data/skills.json';

    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);

    $skills = json_decode($contenu_json, true);

    return is_array($skills) ? $skills : [];
}

/**
 * Récupère la liste des projets depuis le fichier JSON
 * @return array Liste des projets sous forme de tableaux associatifs
 */
function get_projects()
{
    $fichier = __DIR__ . '/data/projects.json';

    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);

    $projects = json_decode($contenu_json, true);

    return is_array($projects) ? $projects : [];
}