<?php
/* The format is:
 * array(
 *     "major release number" => array(
 *         "release" => array(
 *             "source/windows" => array(
 *                 "filename" => "filename.tar.bz2",
 *                 "name"     => "package name",
 *                 "sha256"   => "shasum -256",
 *                 "date"     => "this files release date",
 *                 "note"     => "this file was updated 29feb due to broken phar files..",
 *             ),
 *             "announcement" => "bool, release announcement exists in releases/?",
 *         ),
 *     ),
 * );
 */
$RELEASES = (function (): array {
    $data = [];

    /* PHP 8.6 Release */
    $data['8.6'] = [
        'version' => '8.6.1',
        'date' => '17 Dec 2026',
        'tags' => ['security'], // Set to ['security'] for security releases.
        'sha256' => [
            // WARNING: Order of SHA256 entries here is DIFFERENT from the
            // order in the manifest
            'tar.gz' => '32684d9c10e9a412d7eec42697010f08eeef7fa225f28fef20fda95740c24018',
            'tar.bz2' => '852d0ef985a1aec95c89c68be9c1a09f7c0d1f87f1305984c0441d3a098b2808',
            'tar.xz' => '0f10e14e6ba8727db99623ec63f71db63f7057bb64553b6da5b6332673cb95dd',
        ]
    ];

    /* PHP 8.5 Release */
    $data['8.5'] = [
        'version' => '8.5.14',
        'date' => '17 Dec 2026',
        'tags' => ['security'], // Set to ['security'] for security releases.
        'sha256' => [
            // WARNING: Order of SHA256 entries here is DIFFERENT from the
            // order in the manifest
            'tar.gz' => 'd8dc44125cc86137dbd5d8fa15852ecf319705c07d67ee8068656ee385742ca1',
            'tar.bz2' => '594630390311b5a5414c10976290c1c7ccc89dfd6527ea8ca9287b6643093c55',
            'tar.xz' => '1aa2b57cb65747377cb76c54c21780b6fb5b1906af431f8e2812e5ab3435e17e',
        ]
    ];

    /* PHP 8.4 Release */
    $data['8.4'] = [
        'version' => '8.4.29',
        'date' => '17 Dec 2026',
        'tags' => ['security'], // Set to ['security'] for security releases.
        'sha256' => [
            'tar.gz' => 'af98d3953944696a41a2264fbea8551170ebbcc933527dc846d93ff17849097a',
            'tar.bz2' => '789510506f9157b67c848c9f1674d72fcfcb34aede80e18660d33669e4daf9f7',
            'tar.xz' => 'f9b561a9990affaf48d0bec376a6b8c15c3324db0eac178b2a90a31bd285db47',
        ]
    ];

    /* PHP 8.3 Release */
    $data['8.3'] = [
        'version' => '8.3.38',
        'date' => '17 Dec 2026',
        'tags' => ['security'], // Set to ['security'] for security releases.
        'sha256' => [
            'tar.gz' => 'ca6f298ed88d636d0e5ae32e48d4676f9046ef1d1b7acdea8384a92a1e789c2e',
            'tar.bz2' => 'c0853c44dcd8e92ac47cba9083bd8543dee757256d35ffd90781f00bf42835c7',
            'tar.xz' => 'c66ae4a604629c44af9a702a60961053cbc989c3b1796c5d8f525a5a8f0ea415',
        ]
    ];

    /* PHP 8.2 Release */
    $data['8.2'] = [
        'version' => '8.2.37',
        'date' => '17 Dec 2026',
        'tags' => ['security'], // Set to ['security'] for security releases.
        'sha256' => [
            'tar.gz' => '39f30a037ac1370d4bc4a656d40f73c4997b83bcabebb458c4f64a23e97f2ee1',
            'tar.bz2' => '2dd641c14a70a215fd76dcbeb3378deddcb84fcdb89f862e2ddd23a5a5de7186',
            'tar.xz' => 'aa378de49f461ec66f17e9f6ed6df755452744680fad67275df60e70b40c4263',
        ]
    ];

    $ret = [];
    foreach ($data as $release) {
        $release += ['announcement' => true];
        $version = $release['version'];
        [$major] = explode('.', $version, 2);

        $info = [
            'announcement' => $release['announcement'],
            'tags' => $release['tags'],
            'date' => $release['date'],
            'source' => [],
        ];
        foreach ($release['sha256'] as $format => $hash) {
            $info['source'][] = [
                'filename' => "php-{$version}.{$format}",
                'name' => "PHP {$version} ({$format})",
                'sha256' => $hash,
                'date' => $release['date'],
            ];
        }
        $ret[$major][$version] = $info;
    }
    return $ret;
})();

/**
 * Get latest release version and info.
 *
 * @return array{string, array<string, mixed>|null}
 */
function release_get_latest(): array {
    global $RELEASES;

    $version = '0.0.0';
    $current = null;
    foreach ($RELEASES as $versions) {
        foreach ($versions as $ver => $info) {
            if (version_compare($ver, $version) > 0) {
                $version = $ver;
                $current = $info;
            }
        }
    }

    return [$version, $current];
}

function show_source_releases(): void
{
    global $RELEASES;

    $SHOW_COUNT = 5;

    $current_uri = htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8');

    $i = 0; foreach ($RELEASES as $MAJOR => $major_releases): /* major releases loop start */
        $releases = array_slice($major_releases, 0, $SHOW_COUNT);
?>
        <a id="v<?php echo $MAJOR; ?>"></a>
        <?php foreach ($releases as $v => $a): ?>
          <?php $mver = substr($v, 0, strrpos($v, '.')); ?>
          <?php $stable = $i++ === 0 ? "Current Stable" : "Old Stable"; ?>

          <h3 id="v<?php echo $v; ?>" class="title">
            <span class="release-state"><?php echo $stable; ?></span>
            PHP <?php echo $v; ?>
            (<a href="/ChangeLog-<?php echo $MAJOR; ?>.php#<?php echo urlencode($v); ?>" class="changelog">Changelog</a>)
          </h3>
          <div class="content-box">

            <ul>
              <?php foreach ($a['source'] as $rel): ?>
                <li>
                  <?php download_link($rel['filename'], $rel['filename']); ?>
                  <span class="releasedate"><?php echo date('d M Y', strtotime($rel['date'])); ?></span>
                  <?php
                    if (isset($rel['sha256'])) {
                        echo sha256_html($rel['sha256']);
                    }
                   ?>
                  <?php if (isset($rel['note']) && $rel['note']): ?>
                    <p>
                      <strong>Note:</strong>
                      <?php echo $rel['note']; ?>
                    </p>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
              <li>
                <a href="/downloads.php?os=windows&osvariant=windows-downloads&version=<?php echo urlencode($mver); ?>">
                  Windows downloads
                </a>
              </li>
            </ul>

            <a href="<?php echo $current_uri; ?>#gpg-<?php echo $mver; ?>">GPG Keys for PHP <?php echo $mver; ?></a>
          </div>
        <?php endforeach; ?>
    <?php endforeach; /* major releases loop end */ ?>
<?php
}
