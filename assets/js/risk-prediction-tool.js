/**
 * Risk Prediction Tool — front-end quiz. Plain JavaScript, no build step.
 *
 * Reads the questions, bands and labels from window.rptData (set in PHP, the single
 * source of truth) and builds the step-by-step quiz into each .rpt-app container.
 * Every container gets its own independent state, so several blocks or shortcodes can
 * sit on one page. Scoring is done in the browser; nothing is sent to the server.
 *
 * @copyright 2026 Vernon Spain
 * @license   GNU GPL v3 or later
 */

( function () {
	'use strict';

	var data = window.rptData;
	if ( ! data || ! Array.isArray( data.questions ) || ! data.questions.length ) {
		return;
	}

	var i18n = data.i18n || {};

	/**
	 * Build an element with optional class and text.
	 *
	 * @param {string} tag       Tag name.
	 * @param {string} className Class attribute.
	 * @param {string} text      Text content.
	 * @return {HTMLElement} The element.
	 */
	function make( tag, className, text ) {
		var node = document.createElement( tag );
		if ( className ) {
			node.className = className;
		}
		if ( undefined !== text && null !== text ) {
			node.textContent = text;
		}
		return node;
	}

	/**
	 * Replace "%1$d of %2$d" style placeholders.
	 *
	 * @param {string} template The template string.
	 * @param {number} one      First number.
	 * @param {number} two      Second number.
	 * @return {string} The filled string.
	 */
	function fill( template, one, two ) {
		return String( template || '' )
			.replace( '%1$d', String( one ) )
			.replace( '%2$d', String( two ) );
	}

	/**
	 * The band whose minimum the score reaches (bands are ordered lowest first).
	 *
	 * @param {number} score The total score.
	 * @return {Object} The matching band.
	 */
	function bandFor( score ) {
		var match = data.bands[ 0 ];
		data.bands.forEach( function ( band ) {
			if ( score >= band.min ) {
				match = band;
			}
		} );
		return match;
	}

	/**
	 * Run one quiz inside a container, with its own answer and navigation state.
	 *
	 * @param {HTMLElement} app The .rpt-app container.
	 * @return {void}
	 */
	function initApp( app ) {
		var answers = new Array( data.questions.length ).fill( null );
		var index = 0;

		/**
		 * Draw the current question.
		 *
		 * @return {void}
		 */
		function renderQuestion() {
			var question = data.questions[ index ];
			var total = data.questions.length;
			app.textContent = '';

			var head = make( 'div', 'rpt-progress-head' );
			head.appendChild( make( 'span', 'rpt-step', fill( i18n.step, index + 1, total ) ) );
			var pctValue = Math.round( ( ( index + 1 ) / total ) * 100 );
			head.appendChild( make( 'span', 'rpt-pct', pctValue + '%' ) );
			app.appendChild( head );

			var track = make( 'div', 'rpt-track' );
			var bar = make( 'div', 'rpt-bar' );
			bar.style.width = pctValue + '%';
			track.appendChild( bar );
			app.appendChild( track );

			var fieldset = make( 'fieldset', 'rpt-field' );
			var legend = make( 'legend', 'rpt-legend' );
			legend.appendChild( make( 'span', 'rpt-qnum', ( index + 1 ) + '.' ) );
			legend.appendChild( document.createTextNode( ' ' + question.question ) );
			fieldset.appendChild( legend );

			var nav = make( 'div', 'rpt-nav' );
			var back = make( 'button', 'rpt-btn rpt-btn--ghost', i18n.back || 'Back' );
			back.type = 'button';
			back.disabled = 0 === index;
			back.addEventListener( 'click', function () {
				if ( index > 0 ) {
					index -= 1;
					renderQuestion();
				}
			} );
			var isLast = index === total - 1;
			var next = make( 'button', 'rpt-btn rpt-btn--primary', isLast ? ( i18n.result || 'See my result' ) : ( i18n.next || 'Next' ) );
			next.type = 'button';
			next.disabled = null === answers[ index ];
			next.addEventListener( 'click', function () {
				if ( null === answers[ index ] ) {
					return;
				}
				if ( isLast ) {
					renderResult();
					return;
				}
				index += 1;
				renderQuestion();
			} );

			var list = make( 'div', 'rpt-options' );
			question.options.forEach( function ( option, optionIndex ) {
				var label = make( 'label', 'rpt-opt' );
				var input = document.createElement( 'input' );
				input.type = 'radio';
				input.name = 'rpt-' + question.id + '-' + ( app.dataset.rptInstance || '0' );
				input.value = String( optionIndex );
				input.checked = answers[ index ] === optionIndex;
				if ( input.checked ) {
					label.classList.add( 'rpt-opt--checked' );
				}
				input.addEventListener( 'change', function () {
					answers[ index ] = optionIndex;
					list.querySelectorAll( '.rpt-opt' ).forEach( function ( node ) {
						node.classList.remove( 'rpt-opt--checked' );
					} );
					label.classList.add( 'rpt-opt--checked' );
					next.disabled = false;
				} );
				label.appendChild( input );
				label.appendChild( make( 'span', 'rpt-dot' ) );
				label.appendChild( make( 'span', 'rpt-opt-label', option.label ) );
				list.appendChild( label );
			} );
			fieldset.appendChild( list );
			app.appendChild( fieldset );

			nav.appendChild( back );
			nav.appendChild( next );
			app.appendChild( nav );

			legend.setAttribute( 'tabindex', '-1' );
			legend.focus();
		}

		/**
		 * Draw the result card and move focus to it.
		 *
		 * @return {void}
		 */
		function renderResult() {
			var score = answers.reduce( function ( sum, choice, questionIndex ) {
				if ( null === choice ) {
					return sum;
				}
				var option = data.questions[ questionIndex ].options[ choice ];
				return sum + ( option ? Number( option.points ) : 0 );
			}, 0 );
			var band = bandFor( score );

			app.textContent = '';
			var result = make( 'div', 'rpt-result rpt-result--' + band.key );
			result.setAttribute( 'role', 'status' );

			var resultHead = make( 'div', 'rpt-score-head' );
			var ring = make( 'div', 'rpt-score-ring' );
			ring.appendChild( make( 'span', 'rpt-score-n', String( score ) ) );
			ring.appendChild( make( 'span', 'rpt-score-of', i18n.points || 'points' ) );
			resultHead.appendChild( ring );
			var copy = make( 'div', 'rpt-band-copy' );
			copy.appendChild( make( 'span', 'rpt-band-chip', band.chip ) );
			var title = make( 'h3', 'rpt-band-title', band.title );
			title.setAttribute( 'tabindex', '-1' );
			copy.appendChild( title );
			resultHead.appendChild( copy );
			result.appendChild( resultHead );

			result.appendChild( make( 'p', 'rpt-advice-head', i18n.advice || 'What you should do…' ) );
			var advice = make( 'ul', 'rpt-advice' );
			band.advice.forEach( function ( line ) {
				advice.appendChild( make( 'li', null, line ) );
			} );
			result.appendChild( advice );

			var actions = make( 'div', 'rpt-cta-row' );
			if ( data.directoryUrl ) {
				var find = make( 'a', 'rpt-btn rpt-btn--primary', i18n.findDoctor || 'Find a skin doctor near you' );
				find.href = data.directoryUrl;
				find.rel = 'noopener';
				actions.appendChild( find );
			}
			var retake = make( 'button', 'rpt-btn rpt-btn--ghost', i18n.retake || 'Retake the quiz' );
			retake.type = 'button';
			retake.addEventListener( 'click', function () {
				answers = new Array( data.questions.length ).fill( null );
				index = 0;
				renderQuestion();
			} );
			actions.appendChild( retake );
			result.appendChild( actions );

			app.appendChild( result );
			title.focus();
		}

		renderQuestion();
	}

	var apps = document.querySelectorAll( '.rpt-app[data-rpt-app]' );
	Array.prototype.forEach.call( apps, function ( app, appIndex ) {
		app.dataset.rptInstance = String( appIndex );
		initApp( app );
	} );
}() );
