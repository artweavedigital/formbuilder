<?php
/**
 * FormBuilder — Constructeur de formulaire (ZwiiCMS)
 * @license MIT (code du module)
 */
class formbuilder extends common {

    const VERSION = '1.1.4';
    const REALNAME = 'FormBuilder';
    const DELETE = true;
    const UPDATE = '0.0';
    const DATADIRECTORY = ''; // Données localisées stockées dans module.json (standard Zwii)

    public static $actions = [
        'index'       => self::ROLE_VISITOR,
        'builder'     => self::ROLE_EDITOR,
        'save'        => self::ROLE_EDITOR,
        'config'      => self::ROLE_EDITOR,
        'submissions' => self::ROLE_EDITOR,
        'exportcsv'   => self::ROLE_EDITOR,
        'deleteSub'   => self::ROLE_EDITOR
    ];

    public static $submissions = [];
    public static $pages = [];
    public static $itemsPerPage = 20;

    
    /** 
     * Assure la présence du token CSRF en session.
     * Sur certains environnements, une session peut se retrouver sans clé 'csrf' :
     * on restaure alors la valeur stockée à la connexion (user.accessCsrf).
     */
    private function ensureCsrfSession(): void {
        if (empty($_SESSION['csrf']) && $this->getUser('id')) {
            $stored = $this->getData(['user', $this->getUser('id'), 'accessCsrf']);
            if (!empty($stored)) {
                $_SESSION['csrf'] = $stored;
            }
        }
    }

/** Initialise les données du module si absentes */
    private function update(): void {
        $pageId = $this->getUrl(0);

        if (is_null($this->getData(['module', $pageId, 'config']))) {
            $this->setData([
                'module', $pageId, 'config', [
                    'captcha' => true,
                    'buttonLabel' => 'Envoyer',
                    'successMessage' => 'Merci, votre message a bien été envoyé.',
                    'storeSubmissions' => true,
                    'notifyEmails' => '',
                    'maxUploadSizeMb' => 8,
                    'maxUploadFiles' => 3,
                    'allowedUploadExt' => 'jpg,jpeg,png,pdf,doc,docx'
                ]
            ]);
        }

        if (is_null($this->getData(['module', $pageId, 'schema']))) {
            $this->setData(['module', $pageId, 'schema', []]);
        }

        if (is_null($this->getData(['module', $pageId, 'submissions']))) {
            $this->setData(['module', $pageId, 'submissions', []]);
        }
    }

    /** UI Constructeur (drag & drop) */
    public function builder() {
        $this->ensureCsrfSession();

        if ($this->getUser('permission', __CLASS__, __FUNCTION__) !== true) {
            $this->addOutput(['access' => false]);
            return;
        }

        $this->update();

        $this->addOutput([
            'title' => helper::translate('Constructeur de formulaire'),
            'vendor' => [ 'sortablejs' ],
            'showBarEditButton' => true,
            'view'  => 'builder'
        ]);
    }

    /** Enregistre le schéma via AJAX */
    public function save() {
        $this->ensureCsrfSession();

        if ($this->getUser('permission', __CLASS__, __FUNCTION__) !== true) {
            $this->addOutput(['access' => false]);
            return;
        }

        // Vérification POST + CSRF (sans warning PHP)
        $csrfPost = $_POST['csrf'] ?? '';
        $csrfSess = $_SESSION['csrf'] ?? '';
        if (empty($_POST) || empty($csrfPost) || empty($csrfSess) || hash_equals($csrfSess, $csrfPost) === false) {
            $this->addOutput([
                'display' => self::DISPLAY_JSON,
                'content' => ['ok' => false, 'error' => 'POST/CSRF invalide']
            ]);
            return;
        }

        $pageId = $this->getUrl(0);

        $raw = isset($_POST['schema']) ? $_POST['schema'] : '';
        $schema = json_decode($raw, true);

        if (!is_array($schema)) {
            $this->addOutput([
                'display' => self::DISPLAY_JSON,
                'content' => ['ok' => false, 'error' => 'JSON invalide']
            ]);
            return;
        }

        // Petite sécurisation : limite et structure minimale
        $safe = [];
        foreach ($schema as $item) {
            if (!is_array($item)) { continue; }
            if (empty($item['eid']) || empty($item['type'])) { continue; }
            $span = isset($item['span']) ? (int)$item['span'] : 12;
            $span = max(1, min(12, $span));
            $item['span'] = $span;

            if (!isset($item['props']) || !is_array($item['props'])) { $item['props'] = []; }

            // Nettoyage minimal des props (évite les données absurdes)
            if (isset($item['props']['required'])) { $item['props']['required'] = (bool)$item['props']['required']; }
            if (isset($item['props']['multiple'])) { $item['props']['multiple'] = (bool)$item['props']['multiple']; }

            if (isset($item['props']['allowedExt'])) {
                $item['props']['allowedExt'] = trim((string)$item['props']['allowedExt']);
            }
            if (isset($item['props']['maxFiles'])) {
                $item['props']['maxFiles'] = max(1, min(20, (int)$item['props']['maxFiles']));
            }
            if (isset($item['props']['maxSizeMb'])) {
                $item['props']['maxSizeMb'] = max(1, min(64, (int)$item['props']['maxSizeMb']));
            }

            $safe[] = $item;
        }

        $this->setData(['module', $pageId, 'schema', $safe]);

        $this->addOutput([
            'display' => self::DISPLAY_JSON,
            'content' => ['ok' => true, 'count' => count($safe)]
        ]);
    }

    /** Configuration */
    public function config() {
        $this->ensureCsrfSession();

        if ($this->getUser('permission', __CLASS__, __FUNCTION__) !== true) {
            $this->addOutput(['access' => false]);
            return;
        }

        $this->update();
        $pageId = $this->getUrl(0);

        if ($this->isPost()) {
            $this->setData(['module', $pageId, 'config', [
                'captcha' => $this->getInput('fbConfCaptcha', helper::FILTER_BOOLEAN),
                'buttonLabel' => $this->getInput('fbConfButtonLabel', helper::FILTER_STRING_SHORT, true),
                'successMessage' => $this->getInput('fbConfSuccessMessage', helper::FILTER_STRING_LONG, true),
                'storeSubmissions' => $this->getInput('fbConfStore', helper::FILTER_BOOLEAN),
                'notifyEmails' => $this->getInput('fbConfNotify', helper::FILTER_STRING_LONG, true),
                'maxUploadSizeMb' => (int)$this->getInput('fbConfMaxUpload', helper::FILTER_INT, true),
                'maxUploadFiles' => (int)$this->getInput('fbConfMaxUploadFiles', helper::FILTER_INT, true),
                'allowedUploadExt' => $this->getInput('fbConfAllowedExt', helper::FILTER_STRING_LONG, true),
            ]]);

            $this->addOutput([
                'notification' => helper::translate('Modifications enregistrées'),
                'redirect' => helper::baseUrl() . $this->getUrl(0) . '/config',
                'state' => true
            ]);
            return;
        }

        $this->addOutput([
            'title' => helper::translate('Configuration'),
            'showBarEditButton' => true,
            'view' => 'config'
        ]);
    }

    /** Soumissions */
    public function submissions() {
        $this->ensureCsrfSession();

        if ($this->getUser('permission', __CLASS__, __FUNCTION__) !== true) {
            $this->addOutput(['access' => false]);
            return;
        }

        $this->update();
        $pageId = $this->getUrl(0);

        $subs = (array) $this->getData(['module', $pageId, 'submissions']);
        if (!empty($subs)) {
            $ids = array_reverse(array_keys($subs));
            $subsRev = array_reverse($subs);

            $pagination = helper::pagination($subsRev, $this->getUrl(), self::$itemsPerPage);
            self::$pages = $pagination['pages'];

            for ($i = $pagination['first']; $i < $pagination['last']; $i++) {
                $id = $ids[$i];
                $row = $subsRev[$i];

                $date = isset($row['_meta']['createdOn']) ? helper::dateUTF8('%d/%m/%Y %H:%M', (int)$row['_meta']['createdOn'], self::$i18nUI) : '';
                $ip = isset($row['_meta']['ip']) ? $row['_meta']['ip'] : '';

                $summary = [];
                foreach ($row as $k => $v) {
                    if ($k === '_meta') continue;
                    if (is_array($v)) $v = implode(', ', $v);
                    $summary[] = $k . ' : ' . $v;
                    if (count($summary) >= 4) break;
                }
                $content = $date . ' — ' . $ip . "\n" . implode("\n", $summary);

                self::$submissions[] = [
                    nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8')),
                    template::button('fbDel' . $id, [
                        'class' => 'buttonRed',
                        'href' => helper::baseUrl() . $this->getUrl(0) . '/deleteSub/' . $id,
                        'value' => template::ico('trash'),
                        'help' => 'Supprimer'
                    ])
                ];
            }
        }

        $this->addOutput([
            'title' => helper::translate('Soumissions'),
            'showBarEditButton' => true,
            'view'  => 'submissions'
        ]);
    }

    /** Supprime une soumission */
    public function deleteSub() {
        $this->ensureCsrfSession();

        if ($this->getUser('permission', __CLASS__, __FUNCTION__) !== true) {
            $this->addOutput(['access' => false]);
            return;
        }
        $this->update();
        $pageId = $this->getUrl(0);
        $id = $this->getUrl(2);

        if ($this->getData(['module', $pageId, 'submissions', $id]) === null) {
            $this->addOutput(['access' => false]);
            return;
        }

        $this->deleteData(['module', $pageId, 'submissions', $id]);

        $this->addOutput([
            'redirect' => helper::baseUrl() . $this->getUrl(0) . '/submissions',
            'notification' => helper::translate('Soumission supprimée'),
            'state' => true
        ]);
    }

    /** Export CSV des soumissions */
    public function exportcsv() {
        $this->ensureCsrfSession();

        if ($this->getUser('permission', __CLASS__, __FUNCTION__) !== true) {
            $this->addOutput(['access' => false]);
            return;
        }
        $this->update();
        $pageId = $this->getUrl(0);
        $subs = (array) $this->getData(['module', $pageId, 'submissions']);

        if (empty($subs)) {
            $this->addOutput([
                'redirect' => helper::baseUrl() . $this->getUrl(0) . '/submissions',
                'notification' => helper::translate('Aucune donnée à exporter')
            ]);
            return;
        }

        $filename = 'formbuilder-' . $pageId . '-' . date('Ymd-Hi') . '-' . rand(10, 99) . '.csv';
        $folder = self::FILE_DIR . 'source/data';
        if (!is_dir($folder)) { mkdir($folder, 0755, true); }
        $path = $folder . '/' . $filename;

        // Colonnes (union)
        $cols = [];
        foreach ($subs as $row) {
            foreach ($row as $k => $v) {
                if ($k === '_meta') continue;
                $cols[$k] = true;
            }
        }
        $cols = array_keys($cols);

        $fp = fopen($path, 'w');
        fputcsv($fp, array_merge(['date', 'ip'], $cols), ';', '"');
        foreach ($subs as $row) {
            $date = isset($row['_meta']['createdOn']) ? date('d/m/Y H:i', (int)$row['_meta']['createdOn']) : '';
            $ip = isset($row['_meta']['ip']) ? $row['_meta']['ip'] : '';
            $line = [$date, $ip];
            foreach ($cols as $c) {
                $v = isset($row[$c]) ? $row[$c] : '';
                if (is_array($v)) $v = implode(', ', $v);
                $line[] = $v;
            }
            fputcsv($fp, $line, ';', '"');
        }
        fclose($fp);

        $this->addOutput([
            'redirect' => helper::baseUrl() . $this->getUrl(0) . '/submissions',
            'notification' => sprintf(helper::translate('Export CSV effectué : %s'), $filename),
            'state' => true
        ]);
    }

    
    /**
     * Stocke les fichiers uploadés (champ upload) dans site/file/source/formbuilder/<pageId>/YYYY/MM/
     * Retourne une liste de métadonnées (original, stored, size).
     */
    private function uploadStoreFiles(string $pageId, string $fieldKey, array $fieldProps, array $config): array {
        if (empty($_FILES[$fieldKey])) return [];

        $allowedExt = isset($fieldProps['allowedExt']) && is_string($fieldProps['allowedExt']) && trim($fieldProps['allowedExt']) !== ''
            ? $fieldProps['allowedExt']
            : ($config['allowedUploadExt'] ?? 'jpg,jpeg,png,pdf');

        $allowed = array_values(array_filter(array_map('trim', explode(',', strtolower((string)$allowedExt)))));
        // Blocage de sécurité (même si l’admin se trompe)
        $blocked = ['php','phtml','phar','cgi','pl','asp','aspx','js','html','htm','shtml','svg'];
        $allowed = array_values(array_diff($allowed, $blocked));

        $maxSizeMb = (int)($fieldProps['maxSizeMb'] ?? ($config['maxUploadSizeMb'] ?? 8));
        $maxSizeMb = max(1, min(64, $maxSizeMb));
        $maxSize = $maxSizeMb * 1024 * 1024;

        $maxFiles = (int)($fieldProps['maxFiles'] ?? ($config['maxUploadFiles'] ?? 3));
        $maxFiles = max(1, min(20, $maxFiles));

        $isMultiple = !empty($fieldProps['multiple']);

        $f = $_FILES[$fieldKey];

        // Normalise en liste
        $names = is_array($f['name']) ? $f['name'] : [$f['name']];
        $tmpNames = is_array($f['tmp_name']) ? $f['tmp_name'] : [$f['tmp_name']];
        $errors = is_array($f['error']) ? $f['error'] : [$f['error']];
        $sizes = is_array($f['size']) ? $f['size'] : [$f['size']];

        // Si non multiple : on ne garde que le premier fichier
        if (!$isMultiple) {
            $names = array_slice($names, 0, 1);
            $tmpNames = array_slice($tmpNames, 0, 1);
            $errors = array_slice($errors, 0, 1);
            $sizes = array_slice($sizes, 0, 1);
        }

        // Filtre “aucun fichier”
        $candidates = [];
        for ($i = 0; $i < count($names); $i++) {
            if (empty($names[$i])) continue;
            $candidates[] = $i;
        }

        if (count($candidates) > $maxFiles) {
            self::$inputNotices[$fieldKey] = helper::translate('Trop de fichiers');
            return [];
        }

        // Dossier cible (visible dans le gestionnaire de fichiers)
        $root = self::FILE_DIR . 'source/formbuilder/' . $pageId . '/' . date('Y') . '/' . date('m');
        if (!is_dir($root)) {
            mkdir($root, 0755, true);
        }

        // Sécurise l’exécution sur Apache (si applicable)
        $ht = $root . '/.htaccess';
        if (!file_exists($ht)) {
            @file_put_contents($ht, "Options -Indexes\n<FilesMatch \"\\.(php|phtml|phar|cgi|pl|asp|aspx)$\">\n  Require all denied\n</FilesMatch>\n");
        }
        $idx = $root . '/index.html';
        if (!file_exists($idx)) {
            @file_put_contents($idx, "");
        }

        $out = [];
        $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : null;

        foreach ($candidates as $i) {
            $err = (int)$errors[$i];
            if ($err === UPLOAD_ERR_NO_FILE) continue;
            if ($err !== UPLOAD_ERR_OK) {
                self::$inputNotices[$fieldKey] = helper::translate('Erreur upload');
                continue;
            }

            $size = (int)$sizes[$i];
            if ($size <= 0 || $size > $maxSize) {
                self::$inputNotices[$fieldKey] = helper::translate('Fichier trop volumineux');
                continue;
            }

            $orig = (string)$names[$i];
            $tmp = (string)$tmpNames[$i];

            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            if (empty($ext) || (!empty($allowed) && !in_array($ext, $allowed, true))) {
                self::$inputNotices[$fieldKey] = helper::translate('Type de fichier non autorisé');
                continue;
            }

            // Check MIME (best effort)
            if ($finfo) {
                $mime = finfo_file($finfo, $tmp);
                // on accepte large, mais on refuse ce qui ressemble à du code
                if (is_string($mime) && preg_match('#(php|x-httpd-php|javascript|html)#i', $mime)) {
                    self::$inputNotices[$fieldKey] = helper::translate('Type de fichier non autorisé');
                    continue;
                }
            }

            $token = bin2hex(random_bytes(10));
            $storedName = $token . '.' . $ext;
            $dest = $root . '/' . $storedName;

            if (!@move_uploaded_file($tmp, $dest)) {
                self::$inputNotices[$fieldKey] = helper::translate('Impossible de stocker le fichier');
                continue;
            }

            $out[] = [
                'original' => $orig,
                'stored' => str_replace(self::FILE_DIR . 'source/', 'file/source/', $dest),
                'size' => $size
            ];
        }

        if ($finfo) {
            finfo_close($finfo);
        }

        return $out;
    }

/** Affichage public + soumission */
    public function index() {
        $this->ensureCsrfSession();

        $this->update();
        $pageId = $this->getUrl(0);

        $schema = (array) $this->getData(['module', $pageId, 'schema']);
        $config = (array) $this->getData(['module', $pageId, 'config']);

        if ($this->isPost()) {

            // Captcha Zwii natif
            if (!empty($config['captcha'])) {
                if (password_verify($this->getInput('formbuilderCaptcha', helper::FILTER_INT), $this->getInput('formbuilderCaptchaResult')) === false) {
                    self::$inputNotices['formbuilderCaptcha'] = helper::translate('Captcha incorrect');
                }
            }

            $data = [];
            foreach ($schema as $item) {
                if (!is_array($item) || empty($item['eid']) || empty($item['type'])) continue;
                $props = isset($item['props']) && is_array($item['props']) ? $item['props'] : [];

                // Champs non “data”

                if (in_array($item['type'], ['separator', 'title', 'paragraph', 'image'], true)) {
                    continue;
                }

                $label = isset($props['label']) ? $props['label'] : ('Champ ' . $item['eid']);
                $required = !empty($props['required']);

                // Récupération brute
                $key = 'fb_' . $item['eid'];

                // Upload
                if ($item['type'] === 'upload') {
                    $required = !empty($props['required']);
                    $files = $this->uploadStoreFiles($pageId, $key, $props, $config);

                    if ($required && empty($files)) {
                        self::$inputNotices[$key] = helper::translate('Obligatoire');
                    }

                    // pour le stockage : liste des noms originaux
                    $data[$label] = array_map(function($f){ return $f['original']; }, $files);
                    // métadonnées détaillées
                    if (!empty($files)) {
                        $data['_uploads'][$label] = $files;
                    }
                    continue;
                }


                // Checkbox multiple
                if ($item['type'] === 'checkbox') {
                    $val = isset($_POST[$key]) ? $_POST[$key] : [];
                    if (!is_array($val)) $val = [$val];
                    $val = array_values(array_filter(array_map('trim', $val), fn($x)=>$x!==''));
                    if ($required && empty($val)) {
                        self::$inputNotices[$key] = helper::translate('Obligatoire');
                    }
                    $data[$label] = $val;
                    continue;
                }

                // Autres : filtre basique
                $filter = helper::FILTER_STRING_LONG;
                if ($item['type'] === 'email') $filter = helper::FILTER_MAIL;
                if ($item['type'] === 'number') $filter = helper::FILTER_INT;
                if ($item['type'] === 'date') $filter = helper::FILTER_STRING_SHORT;

                $val = $this->getInput($key, $filter, $required);
                $data[$label] = $val;
            }

            // Stockage + notification si pas d'erreurs
            if (empty(self::$inputNotices)) {

                if (!empty($config['storeSubmissions'])) {
                    $meta = [
                        'createdOn' => time(),
                        'ip' => helper::getIp(4)
                    ];
                    $data['_meta'] = $meta;

                    $subId = helper::increment(1, (array) $this->getData(['module', $pageId, 'submissions']));
                    $this->setData(['module', $pageId, 'submissions', $subId, $data]);
                }

                // Email notification
                $emails = isset($config['notifyEmails']) ? trim($config['notifyEmails']) : '';
                if (!empty($emails)) {
                    $to = array_values(array_filter(array_map('trim', preg_split('/[;, \n]+/', $emails))));
                    if (!empty($to)) {
                        $subject = 'Nouvelle soumission — ' . $this->getData(['page', $pageId, 'title']);
                        $content = "Nouvelle soumission :\n\n";
                        foreach ($data as $k => $v) {
                            if ($k === '_meta') continue;
                            if (is_array($v)) $v = implode(', ', $v);
                            $content .= $k . ' : ' . $v . "\n";
                        }
                        $this->sendMail($to, $subject, $content);
                    }
                }

                $this->addOutput([
                    'notification' => helper::translate($config['successMessage'] ?? 'Envoyé'),
                    'state' => true,
                    'redirect' => helper::baseUrl() . $pageId
                ]);
                return;
            }
        }

        $this->addOutput([
            'title' => $this->getData(['page', $pageId, 'title']),
            'showBarEditButton' => true,
            'showPageContent' => true,
            'view' => 'index'
        ]);

    }
}
