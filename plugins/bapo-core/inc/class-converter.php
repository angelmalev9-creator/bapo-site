<?php
/**
 * Преобразуване на Elementor съдържание и обикновен HTML към Gutenberg блокове.
 *
 * Ползва се от инструмента „БАПО миграция“ за страниците, за които няма ръчно
 * подготвено съдържание в migration/pages/. Резултатът е чист, редактируем блоков
 * код: заглавия, параграфи, списъци, изображения, бутони, акордеони, шорткодове.
 *
 * @package bapo-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Конвертор.
 */
class Bapo_Core_Converter {

	/**
	 * Elementor JSON (масив от елементи) → блокове.
	 *
	 * @param array $elements Елементите на страницата.
	 * @return string
	 */
	public function from_elementor( array $elements ) {
		$out = array();
		foreach ( $elements as $el ) {
			$out[] = $this->element( $el );
		}
		return $this->join( $out );
	}

	/**
	 * Обикновен HTML → блокове.
	 *
	 * @param string $html HTML.
	 * @return string
	 */
	public function from_html( $html ) {
		$html = $this->clean_html( $html );
		if ( '' === trim( wp_strip_all_tags( $html, true ) ) && false === stripos( $html, '<img' ) ) {
			return '';
		}
		$doc = $this->load_dom( $html );
		$out = array();
		$body = $doc->getElementsByTagName( 'body' )->item( 0 );
		if ( $body ) {
			$out = $this->nodes( iterator_to_array( $body->childNodes ) );
		}
		return $this->join( $out );
	}

	/**
	 * Поредица от възли → блокове. Последователните inline възли (текст, <strong>, <a>…)
	 * се събират в един параграф, вместо всеки да става отделен.
	 *
	 * @param DOMNode[] $nodes Възли.
	 * @return string[]
	 */
	private function nodes( array $nodes ) {
		$out    = array();
		$buffer = '';
		$flush  = function () use ( &$buffer, &$out ) {
			if ( '' !== trim( wp_strip_all_tags( $buffer ) ) ) {
				$out[] = $this->paragraph( $buffer );
			}
			$buffer = '';
		};
		foreach ( $nodes as $node ) {
			if ( $this->is_inline_node( $node ) ) {
				$buffer .= XML_TEXT_NODE === $node->nodeType ? esc_html( $node->textContent ) : $this->outer_html( $node );
				continue;
			}
			$flush();
			$out[] = $this->node( $node );
		}
		$flush();
		return $out;
	}

	/**
	 * Inline възел (текст или inline таг, без бутон-линкове).
	 *
	 * @param DOMNode $node Възел.
	 * @return bool
	 */
	private function is_inline_node( $node ) {
		if ( XML_TEXT_NODE === $node->nodeType ) {
			return true;
		}
		if ( XML_ELEMENT_NODE !== $node->nodeType ) {
			return false;
		}
		$tag = strtolower( $node->nodeName );
		if ( 'a' === $tag && preg_match( '/button|btn/i', (string) $node->getAttribute( 'class' ) ) ) {
			return false;
		}
		if ( 'a' === $tag && $node->getElementsByTagName( 'img' )->length ) {
			return false;
		}
		return in_array( $tag, array( 'a', 'strong', 'b', 'em', 'i', 'span', 'br', 'sup', 'sub', 'u', 's', 'mark', 'code', 'small' ), true )
			&& ( 'span' !== $tag || $this->is_inline_only( $node ) );
	}

	/* ------------------------------------------------------------------ */

	/**
	 * Един Elementor елемент.
	 *
	 * @param array $el Елемент.
	 * @return string
	 */
	private function element( $el ) {
		$type     = isset( $el['elType'] ) ? $el['elType'] : '';
		$settings = isset( $el['settings'] ) && is_array( $el['settings'] ) ? $el['settings'] : array();
		$children = isset( $el['elements'] ) && is_array( $el['elements'] ) ? $el['elements'] : array();

		if ( 'widget' === $type ) {
			return $this->widget( isset( $el['widgetType'] ) ? $el['widgetType'] : '', $settings );
		}

		if ( 'section' === $type || 'container' === $type ) {
			// Колони с реално съдържание.
			$cols = array();
			foreach ( $children as $child ) {
				$inner = $this->element( $child );
				if ( '' !== trim( $inner ) ) {
					$cols[] = array(
						'html'  => $inner,
						'width' => isset( $child['settings']['_column_size'] ) ? (int) $child['settings']['_column_size'] : 0,
						'type'  => isset( $child['elType'] ) ? $child['elType'] : '',
					);
				}
			}
			if ( ! $cols ) {
				return '';
			}
			$is_columns = count( $cols ) > 1 && ( 'section' === $type || ! empty( $settings['flex_direction'] ) && 'row' === $settings['flex_direction'] );
			if ( $is_columns && count( $cols ) <= 4 ) {
				$html = "<!-- wp:columns -->\n<div class=\"wp-block-columns\">";
				foreach ( $cols as $c ) {
					$attr  = $c['width'] && $c['width'] < 100 ? array( 'width' => $c['width'] . '%' ) : array();
					$style = $attr ? ' style="flex-basis:' . $attr['width'] . '"' : '';
					$html .= "<!-- wp:column" . ( $attr ? ' ' . wp_json_encode( $attr ) : '' ) . " -->\n<div class=\"wp-block-column\"" . $style . ">\n" . $c['html'] . "\n</div>\n<!-- /wp:column -->";
				}
				$html .= "</div>\n<!-- /wp:columns -->";
				return $html;
			}
			return $this->join( wp_list_pluck( $cols, 'html' ) );
		}

		if ( 'column' === $type ) {
			$out = array();
			foreach ( $children as $child ) {
				$out[] = $this->element( $child );
			}
			return $this->join( $out );
		}

		return '';
	}

	/**
	 * Elementor уиджет → блок(ове).
	 *
	 * @param string $widget Тип.
	 * @param array  $s      Настройки.
	 * @return string
	 */
	private function widget( $widget, $s ) {
		switch ( $widget ) {
			case 'heading':
				$title = isset( $s['title'] ) ? $s['title'] : '';
				$tag   = isset( $s['header_size'] ) ? $s['header_size'] : 'h2';
				if ( '' === trim( wp_strip_all_tags( $title ) ) ) {
					return '';
				}
				if ( preg_match( '/^h([1-6])$/', $tag, $m ) ) {
					$level = (int) $m[1];
					// Малки надписи над заглавия (eyebrow) в Elementor често са p/span/div.
					return $this->heading( $title, $level, isset( $s['link']['url'] ) ? $s['link']['url'] : '' );
				}
				return $this->paragraph( $title, 'is-style-eyebrow' );

			case 'text-editor':
				return $this->from_html( isset( $s['editor'] ) ? $s['editor'] : '' );

			case 'html':
				$html = isset( $s['html'] ) ? $s['html'] : '';
				if ( '' === trim( $html ) ) {
					return '';
				}
				// Чист текстов HTML (без стилове/скриптове) — конвертираме; иначе пазим като HTML блок.
				if ( preg_match( '/<(style|script|svg|form|iframe|canvas)\b/i', $html ) ) {
					return "<!-- wp:html -->\n" . trim( $html ) . "\n<!-- /wp:html -->";
				}
				return $this->from_html( $html );

			case 'image':
				$url = isset( $s['image']['url'] ) ? $s['image']['url'] : '';
				$id  = isset( $s['image']['id'] ) ? (int) $s['image']['id'] : 0;
				if ( ! $url || false !== strpos( $url, 'placeholder.png' ) ) {
					return '';
				}
				$alt = $id ? (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) : '';
				return $this->image( $url, $alt, $id, isset( $s['link']['url'] ) ? $s['link']['url'] : '' );

			case 'button':
				$text = isset( $s['text'] ) ? $s['text'] : '';
				$url  = isset( $s['link']['url'] ) ? $s['link']['url'] : '';
				return $this->buttons( array( array( $text, $url ) ) );

			case 'icon-list':
				$items = array();
				foreach ( isset( $s['icon_list'] ) ? (array) $s['icon_list'] : array() as $it ) {
					$text = isset( $it['text'] ) ? $it['text'] : '';
					$url  = isset( $it['link']['url'] ) ? $it['link']['url'] : '';
					if ( '' === trim( $text ) ) {
						continue;
					}
					$items[] = $url ? '<a href="' . esc_url( $url ) . '">' . wp_kses_post( $text ) . '</a>' : wp_kses_post( $text );
				}
				return $this->list_block( $items, false, 'is-style-checks' );

			case 'image-box':
			case 'icon-box':
				$parts = array();
				if ( 'image-box' === $widget && ! empty( $s['image']['url'] ) ) {
					$parts[] = $this->image( $s['image']['url'], '', isset( $s['image']['id'] ) ? (int) $s['image']['id'] : 0 );
				}
				if ( ! empty( $s['title_text'] ) ) {
					$parts[] = $this->heading( $s['title_text'], 3 );
				}
				if ( ! empty( $s['description_text'] ) ) {
					$parts[] = $this->from_html( wpautop( $s['description_text'] ) );
				}
				return $this->group( $this->join( $parts ), 'is-style-card' );

			case 'accordion':
			case 'toggle':
			case 'tabs':
				$out = array();
				foreach ( isset( $s['tabs'] ) ? (array) $s['tabs'] : array() as $tab ) {
					$title   = isset( $tab['tab_title'] ) ? wp_strip_all_tags( $tab['tab_title'] ) : '';
					$content = isset( $tab['tab_content'] ) ? $this->from_html( $tab['tab_content'] ) : '';
					if ( '' === $title ) {
						continue;
					}
					$out[] = "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>" . esc_html( $title ) . "</summary>" . $content . "</details>\n<!-- /wp:details -->";
				}
				return $this->join( $out );

			case 'shortcode':
				$sc = isset( $s['shortcode'] ) ? trim( $s['shortcode'] ) : '';
				return $sc ? "<!-- wp:shortcode -->\n" . $sc . "\n<!-- /wp:shortcode -->" : '';

			case 'divider':
				return "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->";

			case 'video':
				$url = ! empty( $s['youtube_url'] ) ? $s['youtube_url'] : ( ! empty( $s['vimeo_url'] ) ? $s['vimeo_url'] : '' );
				if ( ! $url ) {
					return '';
				}
				$provider = false !== strpos( $url, 'vimeo' ) ? 'vimeo' : 'youtube';
				return '<!-- wp:embed {"url":"' . esc_url( $url ) . '","type":"video","providerNameSlug":"' . $provider . '","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->' . "\n"
					. '<figure class="wp-block-embed is-type-video is-provider-' . $provider . ' wp-block-embed-' . $provider . ' wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">' . "\n" . esc_url( $url ) . "\n</div></figure>\n<!-- /wp:embed -->";

			case 'google_maps':
				$addr = isset( $s['address'] ) ? $s['address'] : '';
				return $addr ? $this->paragraph( '<a href="https://maps.google.com/?q=' . rawurlencode( $addr ) . '">' . esc_html( $addr ) . '</a>' ) : '';

			case 'spacer':
			case 'theme-post-featured-image':
			case 'jet-listing-grid':
			case 'nav-menu':
			case 'theme-site-logo':
				return '';

			default:
				// Непознат уиджет: ако има текст в настройките — пазим го като параграф, за да не се загуби.
				foreach ( array( 'editor', 'title', 'text', 'description' ) as $k ) {
					if ( ! empty( $s[ $k ] ) && is_string( $s[ $k ] ) ) {
						return $this->from_html( wpautop( $s[ $k ] ) );
					}
				}
				return '';
		}
	}

	/* ------------------------------------------------------------------ */

	/**
	 * DOM възел → блок.
	 *
	 * @param DOMNode $node Възел.
	 * @return string
	 */
	private function node( $node ) {
		if ( XML_TEXT_NODE === $node->nodeType ) {
			$text = trim( $node->textContent );
			return '' !== $text ? $this->paragraph( esc_html( $text ) ) : '';
		}
		if ( XML_ELEMENT_NODE !== $node->nodeType ) {
			return '';
		}
		$tag = strtolower( $node->nodeName );

		switch ( $tag ) {
			case 'h1':
			case 'h2':
			case 'h3':
			case 'h4':
			case 'h5':
			case 'h6':
				$inner = $this->inner_html( $node );
				return '' !== trim( wp_strip_all_tags( $inner ) ) ? $this->heading( $inner, (int) substr( $tag, 1 ) ) : '';

			case 'p':
				$inner = trim( $this->inner_html( $node ) );
				// Параграф, който съдържа само снимка.
				if ( '' === trim( wp_strip_all_tags( $inner ) ) ) {
					$imgs = $node->getElementsByTagName( 'img' );
					return $imgs->length ? $this->img_node( $imgs->item( 0 ) ) : '';
				}
				return $this->paragraph( $inner );

			case 'ul':
			case 'ol':
				$items = array();
				foreach ( $node->childNodes as $li ) {
					if ( XML_ELEMENT_NODE === $li->nodeType && 'li' === strtolower( $li->nodeName ) ) {
						$text = trim( $this->inner_html( $li ) );
						if ( '' !== trim( wp_strip_all_tags( $text ) ) ) {
							$items[] = $text;
						}
					}
				}
				return $this->list_block( $items, 'ol' === $tag );

			case 'img':
				return $this->img_node( $node );

			case 'figure':
				$imgs = $node->getElementsByTagName( 'img' );
				return $imgs->length ? $this->img_node( $imgs->item( 0 ) ) : '';

			case 'blockquote':
				$inner = $this->from_html( $this->inner_html( $node ) );
				return "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">" . $inner . "</blockquote>\n<!-- /wp:quote -->";

			case 'table':
				return $this->table( $node );

			case 'hr':
				return "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->";

			case 'br':
				return '';

			case 'a':
				$cls = (string) $node->getAttribute( 'class' );
				if ( preg_match( '/button|btn/i', $cls ) ) {
					return $this->buttons( array( array( trim( $node->textContent ), $node->getAttribute( 'href' ) ) ) );
				}
				return $this->paragraph( $this->outer_html( $node ) );

			case 'strong':
			case 'b':
			case 'em':
			case 'i':
			case 'span':
				$inner = trim( $this->outer_html( $node ) );
				return '' !== trim( wp_strip_all_tags( $inner ) ) ? $this->paragraph( $inner ) : '';

			case 'div':
			case 'section':
			case 'article':
			case 'header':
			case 'footer':
			case 'main':
			case 'aside':
			case 'nav':
				$out = array();
				// Div само с inline съдържание → един параграф.
				if ( $this->is_inline_only( $node ) ) {
					$inner = trim( $this->inner_html( $node ) );
					return '' !== trim( wp_strip_all_tags( $inner ) ) ? $this->paragraph( $inner ) : '';
				}
				return $this->join( $this->nodes( iterator_to_array( $node->childNodes ) ) );

			case 'style':
			case 'script':
			case 'noscript':
			case 'svg':
				return '';

			default:
				$html = trim( $this->outer_html( $node ) );
				return '' !== $html ? "<!-- wp:html -->\n" . $html . "\n<!-- /wp:html -->" : '';
		}
	}

	/* ------------------------------------------------------------------ */
	/* Генератори на блокове (форматът съвпада със save() на ядрото).     */
	/* ------------------------------------------------------------------ */

	/**
	 * Заглавие.
	 *
	 * @param string $html  Съдържание.
	 * @param int    $level Ниво.
	 * @param string $link  Линк.
	 * @return string
	 */
	public function heading( $html, $level = 2, $link = '' ) {
		$html  = $this->inline( $html );
		if ( $link ) {
			$html = '<a href="' . esc_url( $link ) . '">' . $html . '</a>';
		}
		$level = max( 1, min( 6, (int) $level ) );
		$attrs = 2 === $level ? '' : ' {"level":' . $level . '}';
		return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"wp-block-heading\">{$html}</h{$level}>\n<!-- /wp:heading -->";
	}

	/**
	 * Параграф.
	 *
	 * @param string $html  Съдържание.
	 * @param string $class Клас.
	 * @return string
	 */
	public function paragraph( $html, $class = '' ) {
		$html = $this->inline( $html );
		if ( '' === trim( wp_strip_all_tags( $html ) ) ) {
			return '';
		}
		if ( $class ) {
			return '<!-- wp:paragraph {"className":"' . esc_attr( $class ) . '"} -->' . "\n<p class=\"" . esc_attr( $class ) . "\">{$html}</p>\n<!-- /wp:paragraph -->";
		}
		return "<!-- wp:paragraph -->\n<p>{$html}</p>\n<!-- /wp:paragraph -->";
	}

	/**
	 * Списък.
	 *
	 * @param string[] $items   Елементи (HTML).
	 * @param bool     $ordered Номериран.
	 * @param string   $class   Клас.
	 * @return string
	 */
	public function list_block( array $items, $ordered = false, $class = '' ) {
		if ( ! $items ) {
			return '';
		}
		$attrs = array();
		if ( $ordered ) {
			$attrs['ordered'] = true;
		}
		if ( $class ) {
			$attrs['className'] = $class;
		}
		$tag  = $ordered ? 'ol' : 'ul';
		$html = '<!-- wp:list' . ( $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '' ) . " -->\n<{$tag} class=\"wp-block-list" . ( $class ? ' ' . esc_attr( $class ) : '' ) . "\">";
		foreach ( $items as $it ) {
			$html .= "<!-- wp:list-item -->\n<li>" . $this->inline( $it ) . "</li>\n<!-- /wp:list-item -->";
		}
		return $html . "</{$tag}>\n<!-- /wp:list -->";
	}

	/**
	 * Изображение.
	 *
	 * @param string $url  URL.
	 * @param string $alt  Alt.
	 * @param int    $id   ID на прикачения файл.
	 * @param string $link Линк.
	 * @return string
	 */
	public function image( $url, $alt = '', $id = 0, $link = '' ) {
		$url   = $this->relative_upload_url( $url );
		$attrs = array();
		if ( $id ) {
			$attrs['id'] = (int) $id;
		}
		$attrs['sizeSlug']        = 'large';
		$attrs['linkDestination'] = $link ? 'custom' : 'none';
		$img = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"' . ( $id ? ' class="wp-image-' . (int) $id . '"' : '' ) . '/>';
		if ( $link ) {
			$img = '<a href="' . esc_url( $link ) . '">' . $img . '</a>';
		}
		return '<!-- wp:image ' . wp_json_encode( $attrs ) . " -->\n<figure class=\"wp-block-image size-large\">{$img}</figure>\n<!-- /wp:image -->";
	}

	/**
	 * Бутони.
	 *
	 * @param array $buttons [[текст, url], ...].
	 * @return string
	 */
	public function buttons( array $buttons ) {
		$inner = '';
		foreach ( $buttons as $b ) {
			list( $text, $url ) = $b;
			$text = trim( wp_strip_all_tags( (string) $text ) );
			if ( '' === $text ) {
				continue;
			}
			// Елементор „popup“ действия не работят без Elementor.
			if ( 0 === strpos( (string) $url, '#elementor-action' ) ) {
				$url = '';
			}
			$href   = $url && '#' !== $url ? ' href="' . esc_url( $url ) . '"' : '';
			$inner .= "<!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\"{$href}>" . esc_html( $text ) . "</a></div>\n<!-- /wp:button -->";
		}
		return $inner ? "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">" . $inner . "</div>\n<!-- /wp:buttons -->" : '';
	}

	/**
	 * Група.
	 *
	 * @param string $inner Съдържание.
	 * @param string $class Клас.
	 * @return string
	 */
	public function group( $inner, $class = '' ) {
		if ( '' === trim( $inner ) ) {
			return '';
		}
		$attrs = $class ? array( 'className' => $class, 'layout' => array( 'type' => 'constrained' ) ) : array( 'layout' => array( 'type' => 'constrained' ) );
		return '<!-- wp:group ' . wp_json_encode( $attrs ) . " -->\n<div class=\"wp-block-group" . ( $class ? ' ' . esc_attr( $class ) : '' ) . "\">" . $inner . "</div>\n<!-- /wp:group -->";
	}

	/* ------------------------------------------------------------------ */

	/**
	 * Снимка от DOM възел.
	 *
	 * @param DOMElement $img IMG.
	 * @return string
	 */
	private function img_node( $img ) {
		$src = $img->getAttribute( 'src' );
		if ( ! $src || false !== strpos( $src, 'placeholder.png' ) || 0 === strpos( $src, 'data:' ) ) {
			return '';
		}
		$id = 0;
		if ( preg_match( '/wp-image-(\d+)/', (string) $img->getAttribute( 'class' ), $m ) ) {
			$id = (int) $m[1];
		}
		$link = '';
		if ( $img->parentNode && 'a' === strtolower( $img->parentNode->nodeName ) ) {
			$link = $img->parentNode->getAttribute( 'href' );
		}
		return $this->image( $src, $img->getAttribute( 'alt' ), $id, $link );
	}

	/**
	 * Таблица във формата на core/table (thead/tbody, без фиксирано оформление).
	 *
	 * @param DOMElement $table Таблица.
	 * @return string
	 */
	private function table( $table ) {
		$head = '';
		$body = '';
		foreach ( $table->getElementsByTagName( 'tr' ) as $i => $tr ) {
			$cells   = '';
			$is_head = false;
			foreach ( $tr->childNodes as $cell ) {
				if ( XML_ELEMENT_NODE !== $cell->nodeType ) {
					continue;
				}
				$tag = strtolower( $cell->nodeName );
				if ( ! in_array( $tag, array( 'td', 'th' ), true ) ) {
					continue;
				}
				$in_thead = $tr->parentNode && 'thead' === strtolower( $tr->parentNode->nodeName );
				$is_head  = $in_thead;
				$ctag     = $in_thead ? 'th' : 'td';
				$cells   .= '<' . $ctag . '>' . $this->inline( $this->inner_html( $cell ) ) . '</' . $ctag . '>';
			}
			if ( '' === $cells ) {
				continue;
			}
			if ( $is_head ) {
				$head .= '<tr>' . $cells . '</tr>';
			} else {
				$body .= '<tr>' . $cells . '</tr>';
			}
		}
		if ( '' === $head && '' === $body ) {
			return '';
		}
		$html = '<table>' . ( $head ? '<thead>' . $head . '</thead>' : '' ) . ( $body ? '<tbody>' . $body . '</tbody>' : '' ) . '</table>';
		return '<!-- wp:table {"hasFixedLayout":false} -->' . "\n<figure class=\"wp-block-table\">" . $html . "</figure>\n<!-- /wp:table -->";
	}

	/**
	 * Пуска само позволените inline тагове и маха атрибутите стил/клас.
	 *
	 * @param string $html HTML.
	 * @return string
	 */
	private function inline( $html ) {
		$html = preg_replace( '/\s(?:style|class|data-[a-z\-]+|id)="[^"]*"/i', '', (string) $html );
		$html = wp_kses(
			$html,
			array(
				'a'      => array( 'href' => true, 'target' => true, 'rel' => true ),
				'strong' => array(),
				'b'      => array(),
				'em'     => array(),
				'i'      => array(),
				'br'     => array(),
				'sup'    => array(),
				'sub'    => array(),
				'u'      => array(),
				's'      => array(),
				'mark'   => array(),
				'code'   => array(),
			)
		);
		$html = preg_replace( '/(<br\s*\/?>\s*)+$/i', '', trim( $html ) );
		$html = preg_replace( '/\s+/u', ' ', $html );
		return trim( str_replace( array( '<b>', '</b>', '<i>', '</i>' ), array( '<strong>', '</strong>', '<em>', '</em>' ), $html ) );
	}

	/**
	 * Дали възелът съдържа само inline елементи и текст.
	 *
	 * @param DOMNode $node Възел.
	 * @return bool
	 */
	private function is_inline_only( $node ) {
		$inline = array( 'a', 'strong', 'b', 'em', 'i', 'span', 'br', 'sup', 'sub', 'u', 's', 'mark', 'code', 'small' );
		foreach ( $node->childNodes as $c ) {
			if ( XML_ELEMENT_NODE === $c->nodeType && ! in_array( strtolower( $c->nodeName ), $inline, true ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * URL към uploads → относителен (работи и на staging, и на live).
	 *
	 * @param string $url URL.
	 * @return string
	 */
	private function relative_upload_url( $url ) {
		return preg_replace( '#^https?://[^/]+(/wp-content/uploads/)#i', '$1', (string) $url );
	}

	/**
	 * Почистване на HTML преди парсване.
	 *
	 * @param string $html HTML.
	 * @return string
	 */
	private function clean_html( $html ) {
		$html = (string) $html;
		$html = preg_replace( '#<(style|script|noscript)\b[^>]*>.*?</\1>#is', '', $html );
		$html = preg_replace( '/<!--.*?-->/s', '', $html );
		$html = str_replace( array( "\xC2\xA0", '&nbsp;' ), ' ', $html );
		return trim( $html );
	}

	/**
	 * DOM от HTML (UTF-8).
	 *
	 * @param string $html HTML.
	 * @return DOMDocument
	 */
	private function load_dom( $html ) {
		$doc = new DOMDocument();
		libxml_use_internal_errors( true );
		$doc->loadHTML( '<?xml encoding="UTF-8"><html><body>' . $html . '</body></html>', LIBXML_NOERROR | LIBXML_NOWARNING );
		libxml_clear_errors();
		return $doc;
	}

	/**
	 * Вътрешен HTML на възел.
	 *
	 * @param DOMNode $node Възел.
	 * @return string
	 */
	private function inner_html( $node ) {
		$html = '';
		foreach ( $node->childNodes as $c ) {
			$html .= $node->ownerDocument->saveHTML( $c );
		}
		return $html;
	}

	/**
	 * Външен HTML на възел.
	 *
	 * @param DOMNode $node Възел.
	 * @return string
	 */
	private function outer_html( $node ) {
		return $node->ownerDocument->saveHTML( $node );
	}

	/**
	 * Съединяване на блокове с празен ред.
	 *
	 * @param string[] $parts Части.
	 * @return string
	 */
	private function join( array $parts ) {
		return implode( "\n\n", array_filter( array_map( 'trim', $parts ), 'strlen' ) );
	}
}
