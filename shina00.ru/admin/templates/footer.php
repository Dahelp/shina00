</div>
</div>	 
</div>
</div>
</div>
<script>
$(function () {
	var target = $('[data-field="target"]');
	$(document).on('input', '[data-field="item"]', function () {
		var item = $(this);
		target.html(item.val().length);
		if($(this).val().length >= 5 && $(this).val().length <= 200) { $(this).attr('style', 'border: 1px solid #01b6af;'); } else { $(this).attr('style', 'border: 1px solid #f56b6b;'); }
	});
});
$(function () {
	var target2 = $('[data-field="target2"]');
	$(document).on('input', '[data-field="item2"]', function () {
		var item2 = $(this);
		target2.html(item2.val().length);
		if($(this).val().length >= 5 && $(this).val().length <= 70) { $(this).attr('style', 'border: 1px solid #01b6af;'); } else { $(this).attr('style', 'border: 1px solid #f56b6b;'); }
	});
});
$(function () {
	var target3 = $('[data-field="target3"]');
	$(document).on('input', '[data-field="item3"]', function () {
		var item3 = $(this);
		target3.html(item3.val().length);
		if($(this).val().length >= 5 && $(this).val().length <= 170) { $(this).attr('style', 'border: 1px solid #01b6af;'); } else { $(this).attr('style', 'border: 1px solid #f56b6b;'); }
	});
});
</script>
</body>
</html>