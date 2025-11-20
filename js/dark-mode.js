/**
 * Dark Mode Toggle Functionality
 *
 * Handles theme switching between light and dark modes
 * Persists user preference in localStorage
 */

(function() {
	'use strict';

	// Get the root element and dark mode toggle button
	const rootElement = document.documentElement;
	const darkModeToggle = document.querySelector('.js-dark-mode-toggle');
	const sunIcon = document.querySelector('.sun-icon');
	const moonIcon = document.querySelector('.moon-icon');

	// Check if elements exist
	if (!darkModeToggle || !sunIcon || !moonIcon) {
		return;
	}

	/**
	 * Get the current theme from localStorage or system preference
	 * @returns {string} 'dark' or 'light'
	 */
	function getCurrentTheme() {
		// Check localStorage first
		const savedTheme = localStorage.getItem('theme');
		if (savedTheme) {
			return savedTheme;
		}

		// Fall back to system preference
		if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
			return 'dark';
		}

		return 'light';
	}

	/**
	 * Set the theme on the document
	 * @param {string} theme - 'dark' or 'light'
	 */
	function setTheme(theme) {
		if (theme === 'dark') {
			rootElement.setAttribute('data-theme', 'dark');
			sunIcon.style.display = 'none';
			moonIcon.style.display = 'block';
		} else {
			rootElement.setAttribute('data-theme', 'light');
			sunIcon.style.display = 'block';
			moonIcon.style.display = 'none';
		}

		// Save preference to localStorage
		localStorage.setItem('theme', theme);
	}

	/**
	 * Toggle between dark and light themes
	 */
	function toggleTheme() {
		const currentTheme = rootElement.getAttribute('data-theme');
		const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
		setTheme(newTheme);
	}

	/**
	 * Initialize the theme on page load
	 */
	function initTheme() {
		const theme = getCurrentTheme();
		setTheme(theme);
	}

	// Initialize theme on page load
	initTheme();

	// Add click event listener to toggle button
	darkModeToggle.addEventListener('click', function(e) {
		e.preventDefault();
		toggleTheme();
	});

	// Listen for system theme preference changes
	if (window.matchMedia) {
		window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
			// Only update if user hasn't manually set a preference
			if (!localStorage.getItem('theme')) {
				const newTheme = e.matches ? 'dark' : 'light';
				setTheme(newTheme);
			}
		});
	}

})();
