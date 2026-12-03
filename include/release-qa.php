<?php

/*
What this file does:
    - Generates the download links found at qa.php.net
    - Determines which test results are emailed to news.php.net/php.qa.reports
    - Defines $QA_RELEASES for internal and external (api.php) use, contains all qa related information for future PHP releases

Documentation:
    $QA_RELEASES documentation:
        Configuration:
        - Key is future PHP version number
            - Example: If 5.3.6 is the latest stable release, then use 5.3.7 because 5.3.7-dev is our qa version
            - Typically, this is the only part needing changed
        - active (bool):
            - It's active and being tested here
            - Meaning, the version will be reported to the qa.reports list, and be linked at qa.php.net
            - File extensions .tar.gz and .tar.bz2 are assumed to be available
        - release (array):
            - type: RC, alpha, and beta are examples (case should match filename case)
            - version: 0 if no such release exists, otherwise an integer of the rc/alpha/beta number
            - sha256_bz2: sha256 checksum of this downloadable .tar.bz2 file
            - sha256_gz:  sha256 checksum of this downloadable .tar.gz file
            - sha256_xz: sha256 checksum of this downloadble .xz file
            - date: date of release e.g., 21 May 2011
            - baseurl: base url of where these downloads are located
            - Multiple checksums can be available, see the $QA_CHECKSUM_TYPES array below
        Other variables within $QA_RELEASES are later defined including:
            - reported: versions that make it to the qa.reports mailing list
            - release: all current qa releases, including paths to dl urls (w/ sha256 info)
            - dev_version: dev version
            - $QA_RELEASES is made available at qa.php.net/api.php

TODO:
    - Save all reports (on qa server) for all tests, categorize by PHP version (see buildtest-process.php)
    - Consider storing rc downloads at one location, independent of release master
    - Determine best way to handle rc baseurl, currently assumes .tar.gz/tar.bz2 will exist
    - Determine if $QA_RELEASES is compatible with all current, and most future configurations
    - Determine if $QA_RELEASES can be simplified
    - Determine if alpha/beta options are desired
    - Unify then create defaults for most settings
    - Add option to allow current releases (e.g., retrieve current release info via daily cron, cache, check, configure ~ALLOW_CURRENT_RELEASES)
*/


$QA_RELEASES = [

    '8.2.27' => [
        'active'  => true,
        'release' => [
            'type'       => 'RC',
            'number'     => 0,
            'sha256_bz2' => '',
            'sha256_gz'  => '',
            'sha256_xz'  => '',
            'date'       => '05 Dec 2024',
            'baseurl'    => 'https://downloads.php.net/',
        ],
    ],

    '8.3.31' => [
        'active'  => true,
        'release' => [
            'type'       => 'RC',
            'number'     => 0,
            'sha256_bz2' => '',
            'sha256_gz'  => '',
            'sha256_xz'  => '',
            'date'       => '07 May 2026',
            'baseurl'    => 'https://downloads.php.net/',
        ],
    ],

    '8.4.29' => [
        'active'  => true,
        'release' => [
            'type'       => 'RC',
            'number'     => 1,
            'sha256_bz2' => 'be5f914c2b9ca56caa11248134fb1adb490a87de236bab780ef849e06c169566',
            'sha256_gz'  => '2650573acb6e48bdf4889d9020c457d54c0ff6c09a5a3b4a98c19d7dd4fd2fb3',
            'sha256_xz'  => '06ed3982b80e75d3ecb076de755c43c01709cd60ea83274be80bbd952404e20a',
            'date'       => '03 December 2026',
            'baseurl'    => 'https://downloads.php.net/~calvinb/',
        ],
    ],

    '8.5.14' => [
        'active'  => true,
        'release' => [
            'type'       => 'RC',
            'number'     => 1,
            'sha256_bz2' => 'c33e928f868af3156a273cf25591feaf00e14026a7a5fe6cc142f599be77872e',
            'sha256_gz'  => 'a9964e5fbd0e0ae9d3824d3b3eacd81a48ab39b187970c55c2a33bdf707b8e60',
            'sha256_xz'  => '9f7fdff0b08114835b2567c8f0fdafc75632fe5fd6aa7175df22c282074545ef',
            'date'       => '03 December 2026',
            'baseurl'    => 'https://downloads.php.net/~daniels/',
        ],
    ],

    '8.6.1' => [
        'active'  => true,
        'release' => [
            'type'       => 'RC',
            'number'     => 1,
            'sha256_bz2' => 'c3800bf210769ebc67f6a0f31d3c490bcbcd130ebad53bca1d53229bd900d6ff',
            'sha256_gz'  => '42131de83f4a206b41f97a116fd7b85a7c3864079eeadea0d0fe8a56085465a5',
            'sha256_xz'  => 'eb8c212d606f65667abf1a08a855ad5fbdc2b78df05e57eabc9cb71695de700a',
            'date'       => '3 December 2026',
            'baseurl'    => 'https://downloads.php.net/~svpernova09/',
        ],
    ],
];

/*** End Configuration *******************************************************************/

// This is a list of the possible checksum values that can be supplied with a QA release. Any
// new algorithm is read from the $QA_RELEASES array under the 'release' index for each version
// in the form of "$algorithm_$filetype".
//
// For example, if SHA512 were to be supported, the following indices would have to be added:
//
// 'sha512_bz2' => 'xxx',
// 'sha512_gz'  => 'xxx',
// 'sha512_xz'  => 'xxx',
$QA_CHECKSUM_TYPES = ['sha256'];

// $QA_RELEASES eventually contains just about everything, also for external use
// release  : These are encouraged for use (e.g., linked at qa.php.net)
// reported : These are allowed to report @ the php.qa.reports mailing list

$process_qa_releases = /**
 * @param array<string, array{
 *     active?: bool,
 *     release: array{
 *         type: string,
 *         number: int,
 *         sha256_bz2?: string,
 *         sha256_gz?: string,
 *         sha256_xz?: string,
 *         date: string,
 *         baseurl?: string
 *     }
 * }> $qa_releases
 * @param list<string> $checksum_types
 * @return array<string, mixed>
 */
static function(array $qa_releases, array $checksum_types): array {
    foreach ($qa_releases as $pversion => $info) {

        if (isset($info['active']) && $info['active']) {

            // Allow -dev versions of all active types
            // Example: 5.3.6-dev
            $qa_releases['reported'][] = "{$pversion}-dev";
            $qa_releases[$pversion]['dev_version'] = "{$pversion}-dev";

            // Allow -dev version of upcoming qa releases (rc/alpha/beta)
            // @todo confirm this php version format for all dev versions
            if ((int)$info['release']['number'] > 0) {
                $qa_releases['reported'][] = "{$pversion}{$info['release']['type']}{$info['release']['number']}";
                if (!empty($info['release']['baseurl'])) {

                    // php.net filename format for qa releases
                    // example: php-5.3.0RC2
                    $fn_base = 'php-' . $pversion . $info['release']['type'] . $info['release']['number'];

                    $qa_releases[$pversion]['release']['version'] = $pversion . $info['release']['type'] . $info['release']['number'];
                    foreach ([ 'bz2', 'gz', 'xz' ] as $file_type) {
                        foreach ($checksum_types as $algo) {
                            if (isset($info['release'][$algo . '_' . $file_type])) {
                                $qa_releases[$pversion]['release']['files'][$file_type][$algo] = $info['release'][$algo . '_' . $file_type];
                            }
                        }
                        if (!empty($qa_releases[$pversion]['release']['files'][$file_type])) {
                            $qa_releases[$pversion]['release']['files'][$file_type]['path']= $info['release']['baseurl'] . $fn_base . '.tar.' . $file_type;
                        }
                    }

                    if (empty($qa_releases[$pversion]['release']['files'])) {
                        $qa_releases[$pversion]['release']['enabled'] = false;
                    }
                }
            } else {
                $qa_releases[$pversion]['release']['enabled'] = false;
            }

        }
    }

    // Sorted information for later use
    // @todo need these?
    // $qa_releases['releases']   : All current versions with active qa releases
    foreach ($qa_releases as $pversion => $info) {
        if (isset($info['active']) && $info['active'] && !empty($info['release']['number'])) {
            $qa_releases['releases'][$pversion] = $info['release'];
        }
    }

    return $qa_releases;
};

$QA_RELEASES = $process_qa_releases($QA_RELEASES, $QA_CHECKSUM_TYPES);
unset($process_qa_releases);
