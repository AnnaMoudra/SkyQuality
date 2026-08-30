(function($) {
	$(document).off('submit.mesour-pager');
	$(document).on('submit.mesour-pager', 'form.form-pager', function(e) {
            e.preventDefault();
            var $this = $(this);
            var number = $this.find('.number').val();
            var gridName = $this.closest('[data-mesour-grid]').attr('data-mesour-grid');
            if(!number) return;
            $.get(mesour.getUrlWithParam(gridName, $this.attr('action'), 'pager', 'number', number));
	});
})(jQuery);
