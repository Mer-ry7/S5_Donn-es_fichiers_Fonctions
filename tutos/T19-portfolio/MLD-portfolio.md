Table : PROFIL
--------------
id_profil (PK)
nom
domaine
headline
description
image


Table : COMPETENCE
------------------
id_competence (PK)
nom
id_profil (FK)


Table : PROJET
--------------
id_projet (PK)
nom
description
technologies
status
id_profil (FK)


Table : CONTACT
---------------
id_contact (PK)
type
valeur
id_profil (FK)