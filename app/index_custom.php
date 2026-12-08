<?php
/* MSY additive directory: native Gibbon data only, no schema changes. */

if (!function_exists('msyEscape')) {
    function msyEscape($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

/* Restore the native French locale when another public locale is requested. */
global $gibbon, $pdo;
if ($connection2 ?? null) {
    $frenchLocale = null;
    try {
        $localeStatement = $connection2->prepare("SELECT * FROM gibboni18n WHERE code = 'fr_FR' LIMIT 1");
        $localeStatement->execute();
        $frenchLocale = $localeStatement->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (Throwable $e) {
        $frenchLocale = null;
    }
    if ($frenchLocale) {
        $session->set('i18n', $frenchLocale);
        $session->set('gibboni18nID', $frenchLocale['gibboni18nID'] ?? '0012');
        if (isset($gibbon->locale)) {
            $gibbon->locale->setLocale('fr_FR');
            if ($pdo ?? null) {
                $gibbon->locale->setTextDomain($pdo);
            }
        }
    }
}
?>

<section id="msy-vision" class="msy-vision" aria-labelledby="msy-vision-title">
    <p class="msy-vision__kicker">École communautaire privée d’inspiration baha’ie — Pointe-Noire</p>
    <h2 id="msy-vision-title">ECOLE COMMUNAUTAIRE MSY</h2>
    <p class="msy-vision__motto"><strong>Le courage d’aimer</strong></p>
    <p class="msy-vision__mission">Éduquer les enfants et aider à la transformation sociale.</p>
    <p class="msy-vision__description">Une école communautaire privée d’inspiration baha’ie à Pointe-Noire. Vision : apprendre, créer et servir chaque jour un peu plus ma communauté.</p>
    <div class="msy-vision__grid">
        <section aria-labelledby="msy-values-title">
            <h3 id="msy-values-title">Valeurs fondamentales</h3>
            <ol>
                <li>La Justice</li>
                <li>L’Unité</li>
                <li>L’Excellence</li>
                <li>La Transformation sociale</li>
            </ol>
        </section>
        <section aria-labelledby="msy-strategy-title">
            <h3 id="msy-strategy-title">Orientations stratégiques</h3>
            <ol>
                <li>Recruter, former et accompagner des enseignants bienveillants et compétents ;</li>
                <li>Déployer des programmes scolaires transformateurs ;</li>
                <li>Privilégier des relations positives avec les élèves, les parents d’élèves, le personnel scolaire, l’administration scolaire et les agences et institutions baha’ies.</li>
            </ol>
        </section>
    </div>
    <p class="msy-vision__signature">Fait à Pointe-Noire, le 1er janvier 2025 — Fabrice Doha, Le Promoteur Initiateur de MSY.</p>
</section>

<section id="msy-systeme-congolais" class="msy-congo" aria-labelledby="msy-congo-title">
    <h2 id="msy-congo-title">Système scolaire congolais — République du Congo</h2>
    <p>Cadre congolais, primaire et collège. Les classes natives sont conservées ; aucune classe ni matière inventée.</p>
    <div class="msy-congo__grid">
        <section>
            <h3>Primaire</h3>
            <p><strong>P1 / P2 / P3</strong>, <strong>CP1</strong>, <strong>CP2</strong>, <strong>CE1</strong>, <strong>CE2</strong>, <strong>CM1</strong>, <strong>CM2</strong>. CM2 : préparation au CEPE.</p>
            <p>Matières natives : lecture, français, expression orale et écrite, conjugaison, grammaire, orthographe, vocabulaire, calcul, mathématiques, sciences, sciences d’observation, éducation civique et morale, histoire-géographie, EPS, dessin, chant, activités manuelles.</p>
        </section>
        <section>
            <h3>Collège</h3>
            <p><strong>6e</strong>, <strong>5e</strong>, <strong>4e</strong>, <strong>3e</strong>. 3e : préparation au BEPC.</p>
            <p>Matières natives : français, mathématiques, SVT, physique-chimie, histoire-géographie, ECM, anglais, EPS, informatique, arts plastiques.</p>
        </section>
    </div>
    <p>Périodes : <strong>Trimestre 1</strong>, <strong>Trimestre 2</strong>, <strong>Trimestre 3</strong>. Notation et bulletins : modules natifs vérifiés, aucun barème inventé.</p>
</section>
<?php

$guid = $guid ?? '';
$connection2 = $connection2 ?? null;
$session = $session ?? null;
$schoolYearID = $session ? $session->get('gibbonSchoolYearID') : '';

if ($connection2 && $schoolYearID && function_exists('isActionAccessible') &&
    isActionAccessible($guid, $connection2, '/modules/Form Groups/formGroups.php')) {

    $students = [];
    try {
        $statement = $connection2->prepare("
            SELECT
                gibbonPerson.gibbonPersonID,
                gibbonPerson.title,
                gibbonPerson.firstName,
                gibbonPerson.preferredName,
                gibbonPerson.surname,
                gibbonPerson.officialName,
                gibbonPerson.gender,
                gibbonPerson.studentID,
                gibbonFormGroup.name AS className,
                GROUP_CONCAT(DISTINCT NULLIF(gibbonStudentNote.note, '') SEPARATOR ' | ') AS notes
            FROM gibbonPerson
            JOIN gibbonStudentEnrolment
                ON gibbonStudentEnrolment.gibbonPersonID = gibbonPerson.gibbonPersonID
            JOIN gibbonFormGroup
                ON gibbonFormGroup.gibbonFormGroupID = gibbonStudentEnrolment.gibbonFormGroupID
            LEFT JOIN gibbonStudentNote
                ON gibbonStudentNote.gibbonPersonID = gibbonPerson.gibbonPersonID
            WHERE gibbonStudentEnrolment.gibbonSchoolYearID = :schoolYearID
              AND gibbonPerson.gibbonRoleIDPrimary = '003'
              AND gibbonPerson.status = 'Full'
              AND gibbonPerson.fields LIKE '%\"source\":\"MSY_XLSX_STUDENT\"%'
            GROUP BY
                gibbonPerson.gibbonPersonID,
                gibbonPerson.title,
                gibbonPerson.firstName,
                gibbonPerson.preferredName,
                gibbonPerson.surname,
                gibbonPerson.officialName,
                gibbonPerson.gender,
                gibbonPerson.studentID,
                gibbonFormGroup.name
            ORDER BY gibbonPerson.studentID
        ");
        $statement->execute(['schoolYearID' => $schoolYearID]);
        $students = $statement->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $students = [];
    }
    ?>
    <details class="msy-directory" open id="msy-annuaire-eleves" aria-labelledby="msy-annuaire-eleves-title">
        <summary id="msy-annuaire-eleves-title">Annuaire MSY — élèves</summary>
        <p class="msy-directory__intro">Données issues de la fiche <em>Liste Générale Triée</em>. Classes adaptées à la République du Congo.</p>
        <?php if ($students) { ?>
            <div class="msy-directory__scroll">
                <table>
                    <caption>Élèves — <?php echo count($students); ?> enregistrement(s)</caption>
                    <thead>
                        <tr>
                            <th scope="col">Code élève</th>
                            <th scope="col">Prénom</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Nom officiel</th>
                            <th scope="col">Classe</th>
                            <th scope="col">Genre</th>
                            <th scope="col">Annotation source</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student) { ?>
                            <tr>
                                <td><?php echo msyEscape($student['studentID']); ?></td>
                                <td><?php echo msyEscape($student['preferredName'] ?: $student['firstName']); ?></td>
                                <td><?php echo msyEscape($student['surname']); ?></td>
                                <td><?php echo msyEscape($student['officialName']); ?></td>
                                <td><?php echo msyEscape($student['className']); ?></td>
                                <td><?php echo msyEscape($student['gender']); ?></td>
                                <td><?php echo $student['notes'] ? msyEscape($student['notes']) : '—'; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <p class="msy-directory__intro">Aucun élève MSY n’est disponible pour cette année scolaire.</p>
        <?php } ?>
    </details>
    <?php
}

if ($connection2 && function_exists('isActionAccessible') &&
    isActionAccessible($guid, $connection2, '/modules/Staff/staff_view.php')) {

    $staff = [];
    try {
        $statement = $connection2->prepare("
            SELECT
                gibbonPerson.title,
                gibbonPerson.firstName,
                gibbonPerson.preferredName,
                gibbonPerson.surname,
                gibbonPerson.officialName,
                gibbonPerson.gender,
                gibbonPerson.profession,
                gibbonPerson.jobTitle AS personJobTitle,
                gibbonStaff.type,
                gibbonStaff.jobTitle,
                gibbonStaff.initials
            FROM gibbonStaff
            JOIN gibbonPerson
                ON gibbonPerson.gibbonPersonID = gibbonStaff.gibbonPersonID
            WHERE gibbonPerson.fields LIKE '%\"source\":\"MSY_XLSX_STAFF\"%'
              AND gibbonPerson.status = 'Full'
            ORDER BY gibbonPerson.gibbonPersonID
        ");
        $statement->execute();
        $staff = $statement->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $staff = [];
    }
    ?>
    <details class="msy-directory" open id="msy-annuaire-personnel" aria-labelledby="msy-annuaire-personnel-title">
        <summary id="msy-annuaire-personnel-title">Annuaire MSY — personnel et enseignants</summary>
        <p class="msy-directory__intro">Données issues de la feuille <em>Personnel &amp; Enseignants</em>. Les fonctions sources sont conservées.</p>
        <?php if ($staff) { ?>
            <div class="msy-directory__scroll">
                <table>
                    <caption>Personnel — <?php echo count($staff); ?> enregistrement(s)</caption>
                    <thead>
                        <tr>
                            <th scope="col">Prénom</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Nom officiel</th>
                            <th scope="col">Fonction / Classe</th>
                            <th scope="col">Genre</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($staff as $person) { ?>
                            <tr>
                                <td><?php echo msyEscape($person['preferredName'] ?: $person['firstName']); ?></td>
                                <td><?php echo msyEscape($person['surname']); ?></td>
                                <td><?php echo msyEscape($person['officialName']); ?></td>
                                <td><?php echo msyEscape($person['jobTitle'] ?: $person['personJobTitle']); ?></td>
                                <td><?php echo msyEscape($person['gender']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <p class="msy-directory__intro">Aucun membre du personnel MSY n’est disponible.</p>
        <?php } ?>
    </details>
    <?php
}
