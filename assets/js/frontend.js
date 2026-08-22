(function () {
	'use strict';

	const rootSelector = '[data-wcvir-root]';
	const gallerySelector = '.woocommerce-product-gallery';
	const focusableSelector = [
		'a[href]',
		'button:not([disabled])',
		'textarea:not([disabled])',
		'input:not([disabled])',
		'select:not([disabled])',
		'[tabindex]:not([tabindex="-1"])'
	].join(',');

	function attachmentIdFromImage(img) {
		if (!img) {
			return '';
		}

		const directId = img.getAttribute('data-attachment_id') ||
			img.getAttribute('data-attachment-id') ||
			img.getAttribute('data-o_image_id') ||
			img.getAttribute('data-o-image-id') ||
			img.dataset.attachmentId ||
			img.dataset.oImageId;
		if (directId) {
			return directId;
		}

		const classMatch = (img.className || '').toString().match(/wp-image-(\d+)/);
		return classMatch ? classMatch[1] : '';
	}

	function bestImageFromElement(element) {
		if (!element) {
			return null;
		}

		const link = element.closest('a[href]');
		const img = element.matches('img') ? element : element.querySelector('img');
		const displaySrc = img && (img.dataset.large_image || img.dataset.src || img.currentSrc || img.src);
		const fullSrc = (link && link.href) || (img && (img.dataset.large_image || img.currentSrc || img.src));
		const src = displaySrc || fullSrc;

		if (!src) {
			return null;
		}

		return {
			id: attachmentIdFromImage(img),
			src,
			full: fullSrc || src,
			srcset: img ? (img.getAttribute('srcset') || '') : '',
			sizes: img ? (img.getAttribute('sizes') || '') : '',
			alt: img ? (img.getAttribute('alt') || '') : ''
		};
	}

	function activeGalleryImage() {
		const gallery = document.querySelector(gallerySelector);
		if (!gallery) {
			return null;
		}

		const candidates = [
			'.woocommerce-product-gallery__image.flex-active-slide',
			'.woocommerce-product-gallery__image.slick-current',
			'.woocommerce-product-gallery__image.swiper-slide-active',
			'.woocommerce-product-gallery__image.is-selected',
			'.woocommerce-product-gallery__image:first-child'
		];

		for (const selector of candidates) {
			const data = bestImageFromElement(gallery.querySelector(selector));
			if (data) {
				return data;
			}
		}

		return bestImageFromElement(gallery);
	}

	function updateArtwork(data) {
		if (!data || !data.src) {
			return;
		}

		document.querySelectorAll(rootSelector).forEach((root) => {
			root.dataset.wcvirCurrentImageId = data.id || '';
			root.dataset.wcvirCurrentImageUrl = data.full || data.src;
			root.dataset.wcvirCurrentImageLink = data.full || data.src;
			root.querySelectorAll('[data-wcvir-current-image-link]').forEach((element) => {
				element.dataset.wcvirCurrentImageLink = data.full || data.src;
				element.dataset.wcvirCurrentImageUrl = data.full || data.src;
				element.dataset.wcvirCurrentImageId = data.id || '';
			});
			root.querySelectorAll('[data-wcvir-open]').forEach((button) => {
				button.dataset.imageId = data.id || '';
				button.dataset.imageUrl = data.full || data.src;
			});
			root.querySelectorAll('[data-wcvir-artwork-link]').forEach((link) => {
				link.href = data.full || data.src;
			});
			root.querySelectorAll('[data-wcvir-artwork]').forEach((img) => {
				img.removeAttribute('srcset');
				img.removeAttribute('data-srcset');
				img.removeAttribute('data-src');
				img.removeAttribute('data-lazy-src');
				img.removeAttribute('data-lazy-srcset');
				img.removeAttribute('data-large_image');
				img.classList.remove('lazyload', 'lazyloaded');
				img.loading = 'eager';
				img.dataset.wcvirImageId = data.id || '';
				img.dataset.wcvirFullSrc = data.full || data.src;
				img.src = data.src;
				if (data.srcset) {
					img.setAttribute('srcset', data.srcset);
				}
				if (data.sizes) {
					img.setAttribute('sizes', data.sizes);
				} else {
					img.removeAttribute('sizes');
				}
				if (data.alt) {
					img.alt = data.alt;
				}
			});
		});
	}

	function syncFromGallery() {
		updateArtwork(activeGalleryImage());
	}

	function imageFromVariation(variation) {
		if (!variation || !variation.image || !variation.image.src) {
			return null;
		}

		return {
			id: variation.image_id || variation.image.id || '',
			src: variation.image.full_src || variation.image.src,
			full: variation.image.full_src || variation.image.src,
			srcset: variation.image.srcset || '',
			sizes: variation.image.sizes || '',
			alt: variation.image.alt || ''
		};
	}

	function onVariationFound(event) {
		const variation = event.detail && event.detail.variation ? event.detail.variation : null;
		const jqVariation = arguments.length > 1 ? arguments[1] : null;
		updateArtwork(imageFromVariation(variation || jqVariation));
	}

	function setModalState(root, open) {
		const modal = root.querySelector('[data-wcvir-modal]');
		const dialog = root.querySelector('.wcvir-dialog');
		if (!modal || !dialog) {
			return;
		}

		if (open) {
			root.wcvirLastFocus = document.activeElement;
			syncFromGallery();
			modal.hidden = false;
			document.documentElement.classList.add('wcvir-modal-open');
			setTimeout(() => dialog.focus(), 0);
		} else {
			modal.hidden = true;
			document.documentElement.classList.remove('wcvir-modal-open');
			if (root.wcvirLastFocus && typeof root.wcvirLastFocus.focus === 'function') {
				root.wcvirLastFocus.focus();
			}
		}
	}

	function trapFocus(event) {
		if (event.key !== 'Tab') {
			return;
		}
		const dialog = event.target.closest('.wcvir-dialog');
		if (!dialog) {
			return;
		}

		const focusable = Array.from(dialog.querySelectorAll(focusableSelector)).filter((el) => el.offsetParent !== null);
		if (!focusable.length) {
			event.preventDefault();
			return;
		}

		const first = focusable[0];
		const last = focusable[focusable.length - 1];
		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	}

	function bindRoot(root) {
		if (root.dataset.wcvirBound) {
			return;
		}
		root.dataset.wcvirBound = '1';

		const openButton = root.querySelector('[data-wcvir-open]');
		if (openButton) {
			openButton.addEventListener('click', () => setModalState(root, true));
		}
		root.querySelectorAll('[data-wcvir-close]').forEach((button) => {
			button.addEventListener('click', () => setModalState(root, false));
		});
		root.addEventListener('keydown', trapFocus);
	}

	function bindWooCommerceEvents() {
		document.addEventListener('click', (event) => {
			if (event.target.closest('.flex-control-thumbs, .woocommerce-product-gallery__trigger, .flex-direction-nav, .woocommerce-product-gallery')) {
				setTimeout(syncFromGallery, 0);
				setTimeout(syncFromGallery, 180);
			}
		});

		document.addEventListener('keyup', (event) => {
			if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
				setTimeout(syncFromGallery, 0);
			}
			if (event.key === 'Escape') {
				document.querySelectorAll(`${rootSelector} [data-wcvir-modal]:not([hidden])`).forEach((modal) => {
					setModalState(modal.closest(rootSelector), false);
				});
			}
		});

		document.addEventListener('touchend', () => setTimeout(syncFromGallery, 180), { passive: true });

		if (window.jQuery) {
			window.jQuery(document.body)
				.on('found_variation', '.variations_form', onVariationFound)
				.on('reset_data hide_variation', '.variations_form', function () {
					setTimeout(syncFromGallery, 0);
					setTimeout(syncFromGallery, 180);
				})
				.on('woocommerce_gallery_init wc-product-gallery-after-init', syncFromGallery);
		}
	}

	function observeGallery() {
		const gallery = document.querySelector(gallerySelector);
		if (!gallery || !window.MutationObserver) {
			return;
		}

		const observer = new MutationObserver((mutations) => {
			const relevant = mutations.some((mutation) => {
				return mutation.type === 'attributes' && ['class', 'src', 'srcset', 'data-src', 'data-srcset', 'data-lazy-src', 'data-lazy-srcset', 'data-large_image'].includes(mutation.attributeName || '');
			});
			if (relevant) {
				syncFromGallery();
			}
		});

		observer.observe(gallery, {
			subtree: true,
			attributes: true,
			attributeFilter: ['class', 'src', 'srcset', 'data-src', 'data-srcset', 'data-lazy-src', 'data-lazy-srcset', 'data-large_image']
		});
	}

	function init() {
		document.querySelectorAll(rootSelector).forEach(bindRoot);
		bindWooCommerceEvents();
		observeGallery();
		syncFromGallery();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
}());
