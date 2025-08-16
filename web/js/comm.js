function G(itm){var element=document.getElementById(itm);if(!element){element=document.getElementsByName(itm)[0]}return element}
function autoCheckbox(itm,val,s){var o=document.getElementsByName(itm);if(!o) return;s=s||',';var vals=Array.isArray(val)?val:val.split(s);for(var s=0;s<vals.length;s++){for(i=0;i<o.length;i++){if(o[i].value==trim(vals[s])){o[i].checked=true;break}}}}
function autoRadio(itm,val){var o=document.getElementsByName(itm);if(!o) return;for(var i=0;i<o.length;i++){if(o[i].value==val){o[i].checked=true;break}}}
function autoInput(itm,val){var o=G(itm);if(!o) return;o.value=val}
function autoSelect(itm, val, s) {
	var o = G(itm); 
	if (!o) return; 
	if (o.multiple) {
		if (!Array.isArray(val)) {
			s = s || ',';
			val = val.indexOf(s) != -1 ? val.split(s) : [val];
		}
		for (var j = 0; j < val.length; j++) {
			for (var i = 0; i < o.options.length; i++) {
				if (o.options[i].value == val[j]) {
					o.options[i].selected = true;
					break;
				}
			}
		}
	} else {
		for (i = 0; i < o.options.length; i++) {
			if (o.options[i].value == val) {
				o.selectedIndex = i; break
			}
		}
	}
}
function addoptions(obj,text,val){var o=G(obj);if(!o) return;var opt=document.createElement('OPTION');opt.text=text;opt.value=val;o.options.add(opt,o.length)}
function getCheckboxItem(itm){var allSel='';var o=document.getElementsByName(itm);if(!o) return allSel;for(i=0;i<o.length;i++){if(o[i].checked){allSel=allSel==''?o[i].value:allSel+','+o[i].value}}return allSel}
function trim(str){return str.replace(/(^\s*)|(\s*$)/g,'')}
function choose(sel, id){$(sel).bind('click', function() {$("input[name='"+ id +"']").prop("checked", this.checked);})}
//获取location的请求参数
function reqParam(name) {var reg = new RegExp("(^|&)" + name + "=([^&]*)(&|$)", "i");var r = window.location.search.substr(1).match(reg);if (r != null) return unescape(r[2]);return null;}
function isEmpty(obj) {return obj==undefined || Object.keys(obj).length === 0;}
//cookie
function cookie(name, value, options) {
	if (typeof value != 'undefined') { // name and value given, set cookie
		options = options || {};
		if (value === null) {
			value = '';
			options.expires = -1;
		}
		var expires = '';
		if (options.expires && (typeof options.expires == 'number' || options.expires.toUTCString)) {
			var date;
			if (typeof options.expires == 'number') {
				date = new Date();
				date.setTime(date.getTime() + (options.expires * 24 * 60 * 60 * 1000));
			} else {
				date = options.expires;
			}
			expires = '; expires=' + date.toUTCString(); // use expires attribute, max-age is not supported by IE
		}
		var path = options.path ? '; path=' + options.path : '';
		var domain = options.domain ? '; domain=' + options.domain : '';
		var secure = options.secure ? '; secure' : '';
		document.cookie = [name, '=', encodeURIComponent(value), expires, path, domain, secure].join('');
	} else { // only name given, get cookie
		var cookieValue = null;
		if (document.cookie && document.cookie != '') {
			var cookies = document.cookie.split(';');
			for (var i = 0; i < cookies.length; i++) {
				var cookie = jQuery.trim(cookies[i]);
				// Does this cookie string begin with the name we want?
				if (cookie.substring(0, name.length + 1) == (name + '=')) {
					cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
					break;
				}
			}
		}
		return cookieValue;
	}
}
//获取checkbox指定rel-mark属性值有选中的所有值 
function getSelected(mark) {
	var arr = [];
	$("[rel-mark='"+ mark +"']:checked").each(function(i){
		arr[i] = $(this).val();
	});
	return arr.join(',');
}
//删除提示
function del(){
	if(window.confirm('你确定要删除吗?')) return true;
	else return false;
}
//以下方法基本layer+jquery
/**
 * 获取当前的iframe弹出层
 * @returns {Window|*|null}
 */
function getCurrentLayer(idx) {
	var layuiIframe = idx ? top.document.getElementById("layui-layer-iframe" + idx) : "";
	return layuiIframe && typeof layuiIframe.contentWindow !== "undefined" ? layuiIframe.contentWindow : top;
}
//弹窗 引用layer
function win(options, layer){
	console.log('top.layer:', top.layer?1:0, 'layer:', layer?1:0)
	var isTop = false;
	if (!layer) {
		layer = top.layer;
		isTop = true;
	}
	options.title = options.title || false;
	options.w = options.w || '700px';
	options.h = options.h || '420px';
	options.type = parseInt(options.type || 2); //可传入的值有：0（信息框，默认）1（页面层）2（iframe层）3（加载层）4（tips层）
	options.maxmin  = options.maxmin || false;
	options.cancel = options.cancel || function(index, layero){};
	options.success = options.success || function(layero, index){};
    options.end = options.end || null;
	options.yes = options.yes || function(index, layero){layer.close(index);};
	options.btn = options.btn || false;
    options.resize = options.resize || false;

    if(options.area==undefined){
        options.area = 'auto';
        if(options.w!='auto'&&options.h=='auto')
            options.area = options.w;
        else if(options.w!='auto'&&options.h!='auto')
            options.area = [options.w, options.h];
    }

	if(options.shade==undefined) options.shade = 0.4;
	//if(options.shadeClose==undefined) options.shadeClose = false;

	//if(options.scrollbar==undefined) options.scrollbar = true;
	if(options.closeBtn==undefined) options.closeBtn = 1;
	
	if(options.url==undefined && options.content==undefined) return;
	if(options.content==undefined) options.content = options.url;
	options.restore = options.success;

	var index = layer.open(options);
	if (isTop) {
		top.window.layerIndex = index; //记录顶部最新打开的layer窗口
		top.window.multitabsId = '';
		if (window.frameElement) {
			var frame_id = window.frameElement.id || '';
			if (frame_id.indexOf('multitabs') != -1) { //multitabs多标签兼容处理
				top.window.multitabsId = frame_id;
			}
			console.log('window.frameElement.id', frame_id);
		}
	}
    console.log('isTopLayer', isTop, 'layer.open:', index)
}
//iframe页面关闭自身时
function close_win(func){
	console.log('window.frameElement', window.frameElement)
	if (window.frameElement) {
		console.log('document.referrer', document.referrer)
		console.log('window.location', window.location, 'window.location.pathname', window.location.pathname)
		console.log('window.frameElement.src', window.frameElement.src);
		var frame_id = window.frameElement.id || '';
		if (frame_id.indexOf('multitabs') != -1) { //multitabs多标签兼容处理
			if (window.frameElement.src.indexOf(window.location.pathname) != -1) {
				//这里主体页iframe的id写死
				parent.$('#iframe-content').find('a[data-id="' + frame_id + '"]').next('.mt-close-tab').click();
				return;
			}
		}
	}
    if(!window.name){ //兼容直接打开非layer.open打开处理
        history.go(-1);
        return false;
    }
	//javascript:top.window.history.go(0);//reload();
	var index = top.layer.getFrameIndex(window.name); //先得到当前iframe层的索引
    top.window.layerCloseIndex = index; //用于 topIfrGo
    //console.log('close:',window.name,',',index);
	typeof(func)=="function" && func(); //执行回调
	top.layer.close(index);
}
function ifr_reload(name){
	if(top.frames[name==undefined?"main":name]==undefined) top.location.reload();
	else top.frames[name==undefined?"main":name].location.reload();
}
//顶部ifr刷新或跳转 增加layer识别
function topIfrGo(url, name){
    if (name == undefined) { //window.name
		console.log('top.window.layerCloseIndex', top.window.layerCloseIndex)
        if (top.window.layerCloseIndex) { //取关闭layer窗口的上级窗口名
            var index = top.window.layerCloseIndex;
			if (index) {
				if (top.window.multitabsId) { //兼容multitabs多标签处理
					name = top.window.multitabsId;
					top.window.multitabsId = '';
				} else if (top.frames['layui-layer-iframe' + index]) {
					name = "layui-layer-iframe" + index;
				}
			}

            //console.log('n', name)
            top.window.layerCloseIndex = 0;
            //console.log('topIfrGo:',window.name,',',index, 'parent_name:', name);
        } else if (window.name) {
            name = window.name
        } else {
            if (window.frameElement) {
                var frame_id = window.frameElement.id || '';
                if (frame_id.indexOf('multitabs') != -1) { //multitabs多标签兼容处理
                    name = frame_id;
                }
            }
        }
    }
	console.log('window.frameElement.id', (window.frameElement?window.frameElement.id:''), 'top.frames', top.frames, 'name', name, 'url', url)
	if (top.frames[name]) {
		if (name.indexOf('multitabs') != -1) {
			top.frames[name].src = url ? url : top.frames[name].src;
			if (index) {
				top.layer.close(index);
			}
		} else {
			if (url) top.frames[name].location.href = url;
			else top.frames[name].location.reload();
		}
		/*
		var w = name.indexOf('multitabs')!=-1 ? top.frames[name].contentWindow : top.frames[name]; //兼容multitabs处理
		if (url) top.frames[name].location.href = url;
		else top.frames[name].location.reload();*/
	} else {
		if (url) top.location.href = url;
		else top.location.reload();
	}
}
//html弹窗 传入元素 #id或.class, 回调方法 传入弹窗index及弹窗对象
function pop_html(id, opt, layer){ //succ, yes
	layer = layer||top.layer;
	opt = opt==undefined?{}:opt;
	var index = layer.open({
		title: opt.title==undefined?false:opt.title,
  		closeBtn: 0,
  		area: opt.width==undefined?'auto':opt.width,
		content: id?$(id).html():opt['content'],
		btn: ['确定', '取消'],
		success: function(layero, index){
			typeof opt.succ === "function" && opt.succ(layero, index);
		},
		yes: function(index, layero){
			typeof opt.yes === "function" && opt.yes(layero, index);
			layer.close(index);
  		},
  		cancel: function(index, layero){ 
			typeof opt.cancel === "function" && opt.cancel(layero, index);
			layer.close(index);
		},
        end:function(){
            typeof opt.end === "function" && opt.end();
        }
	});
}
function error_msg(info, data, func){
    top.layer.msg(info, {shade:0.5,shadeClose:true,icon:2,end:function(){
        if(typeof(func)=="function")
            func(data);
    } });
}
function success_msg(info, data, func){
    top.layer.msg(info, {time:top.window.layerTime||2000,shade:0.5,shadeClose:true,icon:1,end:function(){
        if(typeof(func)=="function") func(data);
    } });  
}
//重置alert 引用layer
function alert(msg,func){
	//top.layer.config({});
    top.layer.alert(msg.replace(/\n/g,'<br>'), {
      icon: 3, //?图标
	  title:false,
	  closeBtn:0
    }, function(index){
      	typeof(func)=='function' && func();
		top.layer.close(index);
	}); 
}
function alertOk(msg, data, func) {
	isAlert = top.window.isAlert||0;
	time = top.window.layerTime||(func?1000:2000);

	if(isAlert){
		top.window.isAlert = 0;
		top.layer.alert(msg, { closeBtn: 0, title:false, end:function (data) {
			if(typeof(func)=='function') func(data);
			if(func) eval(func);
		}});
	}else{
		top.layer.msg(msg,{time: time, end:function () {
			if(typeof(func)=='function') func(data);
			if(func) eval(func);
		}});
	}
}
function alertFail(msg, data, func) {
	top.layer.alert(msg, { icon: 5 ,closeBtn: 0, title:false, end:function () {
        if(typeof(func)=='function') func(data);
        if(func) eval(func);
    }});
}
//警告提示框
function alertWarning(msg, func, func2) {
	top.layer.confirm(msg,{
		btn: ['确定', '取消'],
		title:false,closeBtn:0,icon:7,
		yes: function(index, layero){
			if ( typeof func !== "undefined" ) {
				func()
			}
			top.layer.close(index);
		},
		btn2:function(){
			typeof(func2)=='function' && func2();
		}
	})
}
//用于表彰提交成功回调处理 示例
/*
function submitCallback(response) {
    return response;
}*/
//用于表单提交成功的提示处理
function successCallback(msg, data) {
    success_msg(msg, data, function (data) {
        if (typeof data != 'object') data = {}
        if (data._close_win != undefined) {
            close_win(function () {
                topIfrGo(data._url)
            });
        } else {
            if (window.name) {
                //console.log('topIfrGo:',window.name);
                if (!top.window.layerCloseIndex) { //未指定layer关闭窗口时自动获取
                    var index = top.layer.getFrameIndex(window.name); //先得到当前iframe层的索引
                    top.window.layerCloseIndex = index; //用于 topIfrGo
                }
            }
            if (data._reload) {
                topIfrGo(data._url, window.name)
            } else {
                topIfrGo(data._url)
            }
        }
    })
}
//用于表单提交失败的提示处理
function errorCallback(msg, data) {
    error_msg(msg, data, function (data) {
        if (isEmpty(data)) return
        if (data._close_win != undefined) {
            close_win(function () {
                if (data._url != undefined) {
                    topIfrGo(data._url)
                }
            });
        } else if (data._url != undefined) {
            topIfrGo(data._url)
        }
    })
}
function loadingShow(layer){
    layer = layer||top.layer;
    //window.layerLoadingIndex = layer.load(1, {shade: 0.1}); //time: 60*1000,
    //加载层
    window.layerLoadingIndex = layer.msg('Loading...', {icon: 16, shade: 0.3, time:0}); //, time:60*1000
}
function loadingClose(layer){
    layer = layer||top.layer;
    if(window.layerLoadingIndex!=undefined){
        layer.close(window.layerLoadingIndex)
    }
}
//通用操作
if(typeof jQuery != 'undefined'){
    $("body").on("click", "[rel-action=open]", function () {
        var title = $(this).attr('rel-title');
        var type = parseInt($(this).attr('rel-type') || 2);
        var maxmin = $(this).attr('rel-maxmin') ? true : false;
        var relEnd = $(this).attr('rel-end')||'';
        if(relEnd){
            end = function(){eval(relEnd)}
        }else{
            end= null
        }
        close=1;
        if(title=="false") {
            title=false;
            close=0;
        }
		console.log('open', $(this).data("url")||$(this).attr("href"));
        win({content: $(this).data("url")||$(this).attr("href"), type:type, w:$(this).attr('rel-width') || "80%",h:$(this).attr('rel-height') || "70%", title:title, maxmin:maxmin,closeBtn:close, success:function(layero, index){
            //console.log(window.name,'<-layer.open:', index, layero.find('iframe')[0]['name'])
        }, end:end})
        return false;
    });
    $("[rel-action=form]").submit(function () {
        var dataType = $(this).attr("rel-type") || 'json';
        var funcCallback = $(this).attr("rel-callback");
        var funcSuccess = $(this).attr("rel-success") || 'successCallback(response.msg, response.data)';
        var funcError = $(this).attr("rel-error") || 'errorCallback(response.msg, response.data)';
        var csrfContent = $("meta[name=csrf-token]").attr('content');
        var beforeFun = $(this).attr("rel-before") || "";

        if (beforeFun) {
            var beforeFunRet = eval(beforeFun); //console.log(beforeFunRet)
            if (typeof beforeFunRet === "object") { //模拟 {code:0,msg:"ok"}
                if (beforeFunRet.code) {
                    loadingClose();
                    alertFail(beforeFunRet.msg);
                    return false;
                }
            } else {
                if (!beforeFunRet) {
                    loadingClose();
                    return false;
                }
            }
        }
        loadingShow();

        $(this).ajaxSubmit({
            dataType: dataType,
            headers: {"X-CSRF-Token": csrfContent},
            success: function (response, status, xhr) {
                loadingClose();
                if (funcCallback) {
                    var ret = eval(funcCallback);
                    if (ret && ret.code != undefined) {
                        response = ret;
                    }
                }
                if (response.code != undefined) {
                    if (response.code == 0) {
                        eval(funcSuccess);
                    } else {
                        eval(funcError);
                    }
                }
            },
            error: function (response) {
                loadingClose();
                alertFail("系统出错：" + response.statusText)
            }
        });
        return false;
    });
	$("body").on("click", "[rel-action=del]", function(){
		var url = $(this).data("url")||$(this).attr("href");
		var msg = $(this).attr("rel-msg") || "你确定要删除吗?";
		var csrfContent = $("meta[name=csrf-token]").attr('content');
		var id = $(this).attr("rel-id") || 0;
		var funcOk = $(this).attr("rel-ok") || "topIfrGo(data ? data._url :'')";
		var requestData = $(this).attr('rel-params') || {};
		if ( typeof requestData !== "object" ) {
			requestData = JSON.parse(requestData)
		}

		if ( id ) {
			requestData['id'] = id;
		}
		alertWarning(msg, function(){
			var index = layer.load(1); //0代表加载的风格，支持0-2
			$.ajax({
				type:"GET",
				url: url,
				data:requestData,
				headers:{"X-CSRF-Token":csrfContent},
				dataType:'json',
				success: function (res) {
					layer.close(index);
					if ( res.code==0) {
						alertOk(res.msg, res.data, funcOk);
					} else {
						alertFail(res.msg);
					}
				},error: function(XMLHttpRequest, textStatus, errorThrown) {
					layer.close(index);
					console.log(XMLHttpRequest, textStatus, errorThrown)
				}
			})
		})
		return false;
	});
	$("body").on("click", "[rel-action=url]", function(){
		var url = $(this).data("url")||$(this).attr("href");

		var csrfContent = $("meta[name=csrf-token]").attr('content');
		var id = $(this).attr("rel-id") || 0;
		var funcOk = $(this).attr("rel-ok") || "topIfrGo(data ? data._url :'')";
		var requestData = $(this).attr('rel-params') || {};
		if ( typeof requestData !== "object" ) {
			requestData = JSON.parse(requestData)
		}

		if ( id ) {
			requestData['id'] = id;
		}
		var index = layer.load(1); //0代表加载的风格，支持0-2
		$.ajax({
			type:"GET",
			url: url,
			data:requestData,
			headers:{"X-CSRF-Token":csrfContent},
			dataType:'json',
			success: function (res) {
				layer.close(index);
				if ( res.code==0) {
					alertOk(res.msg, res.data, funcOk);
				} else {
					alertFail(res.msg);
				}
			},error: function(XMLHttpRequest, textStatus, errorThrown) {
				layer.close(index);
				console.log(XMLHttpRequest, textStatus, errorThrown)
			}
		})
		return false;
	});

	//Prompt
	$("body").on("click", "[rel-action=prompt]", function(){
		var url = $(this).data("url")||$(this).attr("href");
		var csrfContent = $("meta[name=csrf-token]").attr('content');
		var id = $(this).attr("rel-id") || 0;
		var funcOk = $(this).attr("rel-ok") || "topIfrGo(data ? data._url :'')";
		var requestData = $(this).attr('rel-params') || {};
		var prefunc = $(this).attr("rel-pre") || '';
		var name = $(this).attr("rel-name") || 'text';
        var method = $(this).attr("rel-method") || 'GET';
        if (method!='POST') method = 'GET';
		if ( typeof requestData !== "object" ) {
			requestData = JSON.parse(requestData)
		}
		if ( id ) {
			requestData['id'] = id;
		}
		//console.log(prefunc);
		if(prefunc){
			requestData = window[prefunc].call(this, requestData);
		}
		if (requestData === false) {
			return false;
		}

		//formType 输入框类型，支持0（文本）默认1（密码）2（多行文本）
		layer.prompt({title: $(this).attr("rel-title") || "请输入内容，并确认",
            value: $(this).attr('rel-value') || '', formType: $(this).attr("formType") || 0}, function(text, index){
			layer.close(index);
			requestData[name] = text; //请求项置输入值
			index = layer.load(1); //0代表加载的风格，支持0-2
			$.ajax({
				type: method,
				url: url,
				data:requestData,
				headers:{"X-CSRF-Token":csrfContent},
				dataType:'json',
				success: function (res) {
					layer.close(index);
					if ( res.code==0) {
						alertOk(res.msg, res.data, funcOk);
					} else {
						alertFail(res.msg);
					}
				},error: function(XMLHttpRequest, textStatus, errorThrown) {
					layer.close(index);
					console.log(XMLHttpRequest, textStatus, errorThrown)
				}
			})
		});
		return false;
	});
}