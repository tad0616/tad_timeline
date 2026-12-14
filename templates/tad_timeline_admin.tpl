<div class="container-fluid mod-tad-timeline mod-tad-timeline-admin">
  <{if $now_op|default:false}>
    <{include file="$xoops_rootpath/modules/$xoops_dirname/templates/op_`$now_op`.tpl"}>
  <{/if}>
</div>

<script>
  $(document).ready(function(){
    $('[data-bs-toggle="tooltip"]').tooltip();
  });
</script>
