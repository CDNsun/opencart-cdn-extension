<?php
class ControllerExtensionModuleCdnsunCdn extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('extension/module/cdnsun_cdn');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$post = $this->request->post;
			$post['module_cdnsun_cdn_domain'] = $this->normalizeDomain($post['module_cdnsun_cdn_domain']);

			$this->model_setting_setting->editSetting('module_cdnsun_cdn', $post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('extension/module/cdnsun_cdn', 'user_token=' . $this->session->data['user_token'], true));
		}

		$data['error_warning'] = isset($this->error['warning']) ? $this->error['warning'] : '';
		$data['error_domain'] = isset($this->error['domain']) ? $this->error['domain'] : '';

		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];
			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}

		$data['breadcrumbs'] = array();
		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);
		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true)
		);
		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/module/cdnsun_cdn', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['action'] = $this->url->link('extension/module/cdnsun_cdn', 'user_token=' . $this->session->data['user_token'], true);
		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);

		if (isset($this->request->post['module_cdnsun_cdn_domain'])) {
			$data['module_cdnsun_cdn_domain'] = $this->request->post['module_cdnsun_cdn_domain'];
		} else {
			$data['module_cdnsun_cdn_domain'] = $this->config->get('module_cdnsun_cdn_domain');
		}

		if (isset($this->request->post['module_cdnsun_cdn_status'])) {
			$data['module_cdnsun_cdn_status'] = $this->request->post['module_cdnsun_cdn_status'];
		} else {
			$data['module_cdnsun_cdn_status'] = $this->config->get('module_cdnsun_cdn_status');
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/module/cdnsun_cdn', $data));
	}

	public function install() {
		$this->load->model('setting/event');
		$this->model_setting_event->deleteEventByCode('cdnsun_cdn');
		$this->model_setting_event->addEvent(
			'cdnsun_cdn',
			'catalog/view/*/after',
			'extension/module/cdnsun_cdn/rewrite',
			1,
			1000
		);
	}

	public function uninstall() {
		$this->load->model('setting/event');
		$this->model_setting_event->deleteEventByCode('cdnsun_cdn');

		$this->load->model('setting/setting');
		$this->model_setting_setting->deleteSetting('module_cdnsun_cdn');
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/module/cdnsun_cdn')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if (!empty($this->request->post['module_cdnsun_cdn_status'])) {
			$domain = $this->normalizeDomain($this->request->post['module_cdnsun_cdn_domain']);

			if (!$domain || !filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
				$this->error['domain'] = $this->language->get('error_domain');
			}
		}

		return !$this->error;
	}

	private function normalizeDomain($domain) {
		$domain = strtolower(trim((string)$domain));
		$domain = preg_replace('#^https?://#i', '', $domain);

		return rtrim($domain, '/');
	}
}
