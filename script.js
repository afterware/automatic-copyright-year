jQuery(function () {
    var year = String(new Date().getFullYear());
    var footers = document.querySelectorAll('footer');

    footers.forEach(function (footer) {
        var walker = document.createTreeWalker(footer, NodeFilter.SHOW_TEXT);
        while (walker.nextNode()) {
            var node = walker.currentNode;
            if (!node.parentElement.closest('style, script, textarea') &&
                node.nodeValue.indexOf('[wpsos_year]') !== -1) {
                node.nodeValue = node.nodeValue.split('[wpsos_year]').join(year);
            }
        }
    });
});
