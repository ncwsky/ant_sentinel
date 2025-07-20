//时间选择器
var dateItems = document.querySelectorAll('input.laydate')
for(i=0;i<dateItems.length;i++){
    var format, type = dateItems[i].getAttribute('rel-type') || "datetime";
    if ( dateItems[i].getAttribute('rel-format') ) {
        format = dateItems[i].getAttribute('rel-format');
    } else {
        format = type == "datetime" ? "yyyy-MM-dd HH:mm:ss" : "yyyy-MM-dd";
    }
    if(dateItems[i].name.indexOf('_ymd')!=-1) {
        type='date';
        format = 'yyyy-MM-dd';
    }
    laydate.render({
        elem: dateItems[i],
        type: type,
        format:  format
    });
}