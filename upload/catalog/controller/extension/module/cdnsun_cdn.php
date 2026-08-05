<?php
class ControllerExtensionModuleCdnsunCdn extends Controller {
	public function rewrite(&$route, &$data, &$output) {
		if (!$this->config->get('module_cdnsun_cdn_status') || !is_string($output) || $output === '') {
			return;
		}

		$domain = strtolower(trim((string)$this->config->get('module_cdnsun_cdn_domain')));
		$domain = preg_replace('#^https?://#i', '', $domain);
		$domain = rtrim($domain, '/');

		if (!$domain || !filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
			return;
		}

		$cdn = 'https://' . $domain;
		$origins = array_unique(array_filter(array(
			$this->config->get('config_url'),
			$this->config->get('config_ssl'),
			defined('HTTP_SERVER') ? HTTP_SERVER : '',
			defined('HTTPS_SERVER') ? HTTPS_SERVER : ''
		)));

		$output = preg_replace_callback(
			'~((?:\b(?:src|href|poster)|\bdata-(?:src|original|lazy-src))\s*=\s*)(["\'])(.*?)\2~i',
			function($match) use ($cdn, $origins) {
				return $match[1] . $match[2] . $this->rewriteUrl($match[3], $cdn, $origins) . $match[2];
			},
			$output
		);

		$output = preg_replace_callback(
			'~((?:\bsrcset|\bdata-(?:srcset|lazy-srcset))\s*=\s*)(["\'])(.*?)\2~i',
			function($match) use ($cdn, $origins) {
				$candidates = preg_split('/\s*,\s*/', $match[3]);

				foreach ($candidates as &$candidate) {
					if (preg_match('/^(\S+)(.*)$/', $candidate, $parts)) {
						$candidate = $this->rewriteUrl($parts[1], $cdn, $origins) . $parts[2];
					}
				}
				unset($candidate);

				return $match[1] . $match[2] . implode(', ', $candidates) . $match[2];
			},
			$output
		);

		$output = preg_replace_callback(
			'~url\(\s*(["\']?)([^"\')]+)\1\s*\)~i',
			function($match) use ($cdn, $origins) {
				return 'url(' . $match[1] . $this->rewriteUrl(trim($match[2]), $cdn, $origins) . $match[1] . ')';
			},
			$output
		);
	}

	private function rewriteUrl($url, $cdn, array $origins) {
		$url = trim((string)$url);
		$cdn_host = parse_url($cdn, PHP_URL_HOST);

		if ($url === '' || strpos($url, $cdn . '/') === 0 || strpos($url, '//' . $cdn_host . '/') === 0) {
			return $url;
		}

		foreach ($origins as $origin) {
			$origin = rtrim((string)$origin, '/');

			if ($origin === '') {
				continue;
			}

			foreach (array('/image/', '/catalog/view/') as $path) {
				if (strpos($url, $origin . $path) === 0) {
					return $cdn . substr($url, strlen($origin));
				}

				$scheme_relative_origin = preg_replace('#^https?:#i', '', $origin);

				if (strpos($url, $scheme_relative_origin . $path) === 0) {
					return $cdn . substr($url, strlen($scheme_relative_origin));
				}
			}
		}

		$relative = ltrim($url, '/');

		if (strpos($relative, 'image/') !== 0 && strpos($relative, 'catalog/view/') !== 0) {
			return $url;
		}

		if (strpos($url, '/') === 0) {
			return $cdn . '/' . $relative;
		}

		$store_path = trim((string)parse_url((string)$this->config->get('config_ssl'), PHP_URL_PATH), '/');

		return $cdn . '/' . ($store_path ? $store_path . '/' : '') . $relative;
	}
}
