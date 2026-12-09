/* MDIVED — local site search
   Client-side search over a curated index of published pages.
   No server, API or database: nothing leaves the browser. */
(function () {
  'use strict';

  var SEARCH_INDEX = [
    { title: 'Home', url: 'index.html', summary: 'Introducing Mdived Technologies Ltd. — technology with purpose.', keywords: 'home mdived technology company bangladesh overview' },
    { title: 'About Mdived', url: 'about.html', summary: 'Who we are, our purpose, mission, vision and values.', keywords: 'about company identity mission vision values philosophy purpose' },
    { title: 'Mission & Vision', url: 'about.html#mission-vision', summary: 'Our mission, our vision and the philosophy behind them.', keywords: 'mission vision philosophy purpose goals direction' },
    { title: 'Our Story', url: 'story.html', summary: 'The founding motivation and long-term outlook of Mdived.', keywords: 'story founding history began founder motivation journey' },
    { title: 'Founder & CEO', url: 'founder.html', summary: 'Md. Mofakkerul Islam Nahid, Founder & CEO of Mdived Technologies Ltd.', keywords: 'founder ceo leadership nahid mofakkerul islam gaibandha biography portrait' },
    { title: 'Technology', url: 'technology.html', summary: 'Our technology outlook, areas of exploration and guiding principles.', keywords: 'technology software intelligent systems connected research development innovation security privacy' },
    { title: 'Products & Projects', url: 'products.html', summary: 'A flexible catalogue for owner-confirmed products and projects.', keywords: 'products platforms apps projects catalogue available concept development' },
    { title: 'Help & Support', url: 'support.html', summary: 'Support routes and how to reach Mdived Technologies Ltd.', keywords: 'support help contact questions faq assistance report problem' },
    { title: 'Privacy Policy', url: 'privacy.html', summary: 'How this website handles information and technical data.', keywords: 'privacy policy data information protection cookies security' },
    { title: 'Terms of Use', url: 'terms.html', summary: 'The terms that govern use of the Mdived website.', keywords: 'terms of use legal conditions acceptable intellectual property disclaimer' },
    { title: 'Cookie Policy', url: 'cookies.html', summary: 'How cookies and technical storage are used on this website.', keywords: 'cookies policy storage tracking analytics consent' },
    { title: 'Copyright & Intellectual Property', url: 'copyright.html', summary: 'Ownership of website materials and third-party rights.', keywords: 'copyright intellectual property trademark ownership rights permission' },
    { title: 'Our Values', url: 'about.html#values', summary: 'Innovation, integrity, quality, simplicity, human progress, collaboration, global outlook.', keywords: 'values principles integrity quality simplicity collaboration innovation progress global' }
  ];

  var searchToggle = document.querySelector('.search-toggle');
  var searchPanel = document.getElementById('search-panel');
  var searchInput = document.getElementById('site-search-input');
  var searchClose = document.querySelector('.search-close');
  var resultsList = document.getElementById('search-results');
  var searchReturnFocus = null;

  function openSearch() {
    if (!searchPanel) { return; }
    searchReturnFocus = document.activeElement;
    searchPanel.hidden = false;
    if (searchToggle) { searchToggle.setAttribute('aria-expanded', 'true'); }
    if (searchInput) { searchInput.focus(); }
  }

  function closeSearch() {
    if (!searchPanel || searchPanel.hidden) { return; }
    searchPanel.hidden = true;
    if (searchToggle) { searchToggle.setAttribute('aria-expanded', 'false'); }
    if (resultsList) { resultsList.innerHTML = ''; }
    if (searchInput) { searchInput.value = ''; }
    if (searchReturnFocus && typeof searchReturnFocus.focus === 'function') {
      searchReturnFocus.focus();
    }
  }

  function renderResults(query) {
    if (!resultsList) { return; }
    var term = query.trim().toLowerCase();
    resultsList.innerHTML = '';
    if (term.length < 2) { return; }

    var matches = SEARCH_INDEX.filter(function (page) {
      return (page.title + ' ' + page.summary + ' ' + page.keywords).toLowerCase().indexOf(term) !== -1;
    }).slice(0, 7);

    if (!matches.length) {
      var empty = document.createElement('li');
      empty.className = 'search-empty';
      empty.textContent = 'No results found. Try another keyword.';
      resultsList.appendChild(empty);
      return;
    }

    matches.forEach(function (page) {
      var li = document.createElement('li');
      li.className = 'search-result';
      var link = document.createElement('a');
      link.href = page.url;
      var title = document.createElement('span');
      title.className = 'result-title';
      title.textContent = page.title;
      var summary = document.createElement('span');
      summary.className = 'result-summary';
      summary.textContent = page.summary;
      link.appendChild(title);
      link.appendChild(summary);
      li.appendChild(link);
      resultsList.appendChild(li);
    });
  }

  if (searchToggle) { searchToggle.addEventListener('click', openSearch); }
  if (searchClose) { searchClose.addEventListener('click', closeSearch); }
  if (searchInput) {
    searchInput.addEventListener('input', function () { renderResults(searchInput.value); });
    searchInput.addEventListener('keydown', function (event) {
      if (event.key === 'Enter') {
        event.preventDefault();
        var first = resultsList && resultsList.querySelector('.search-result a');
        if (first) { window.location.href = first.getAttribute('href'); }
      }
    });
  }
  if (resultsList) {
    resultsList.addEventListener('click', function (event) {
      if (event.target.closest('a')) { closeSearch(); }
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && searchPanel && !searchPanel.hidden) { closeSearch(); }
  });
})();
