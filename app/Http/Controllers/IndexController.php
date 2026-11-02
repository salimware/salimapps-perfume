<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Config;
use SEO;

class IndexController extends Controller
{
	public function index() {
		$placeholder = Storage::url('uploads/images/no-image.png');
		$results = Config::getConfig('design_slider');
		$row = 0;

		SEO::setTitle(Config::getConfig('config_company'));
		SEO::setDescription(substr(strip_tags(Config::getConfig('config_description')), 0, 150));
		SEO::opengraph()->setUrl(url(route('index')));
		SEO::addImages(asset('storage/' . Config::getConfig('config_image')));

		if (!empty(Config::getConfig('design_interval'))) {
            $data['interval'] = Config::getConfig('design_interval');
        } else {
            $data['interval'] = '1000';
        }

		if (!empty($results)) {
			foreach ($results as $slider) {
				if (Storage::disk('public')->exists($slider['image'])) {
					$image = Storage::url($slider['image']);
				} else {
					$image = $placeholder;
				}

				if ($row == 0) {
					$style = ' active ';
				} else {
					$style = '';
				}

				$sliders[] = array(
					'row'			=> $row,
					'style'			=> $style,
					'image'         => $image,
					'title'         => $slider['title'],
					'description'   => $slider['description'],
					'url'           => $slider['url']
				);

				$row++;
			}
		} else {
			$sliders = array();
		}

		$data['sections'] = Config::getSections();
		$data['design_client'] = Config::getConfig('design_client');
		$data['design_portfolio'] = Config::getConfig('design_portfolio');

		return view('index', [
			'title'		=> Config::getConfig('config_company'),
			'sliders'	=> $sliders,
			'data'		=> $data
		]);
	}
}