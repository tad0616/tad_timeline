<{$toolbar|default:''}>
<div class="mod-tad-timeline">
  <{if $now_op|default:false}>
    <{include file="$xoops_rootpath/modules/$xoops_dirname/templates/op_`$now_op`.tpl"}>
  <{/if}>
</div>

<script>
  $(document).ready(function(){
    $('[data-bs-toggle="tooltip"]').tooltip();
  });
</script>
