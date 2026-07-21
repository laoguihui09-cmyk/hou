<?php /*a:3:{s:72:"/www/wwwroot/wp.amazonhub.site/application/index/view/user/verified.html";i:1675173199;s:72:"/www/wwwroot/wp.amazonhub.site/application/index/view/public/header.html";i:1650557896;s:72:"/www/wwwroot/wp.amazonhub.site/application/index/view/public/footer.html";i:1667183552;}*/ ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no" name="viewport"><meta content="yes" name="apple-mobile-web-app-capable"><meta content="black" name="apple-mobile-web-app-status-bar-style"><meta content="telephone=no" name="format-detection"><meta content="email=no" name="format-detection"><title>实名认证</title><style type="text/css">        html {
            font-size: 35px;
        }
    </style><link rel="stylesheet" type="text/css" href="/static/wap/css/common.css"><script type="text/javascript" src="/bignumber.min.js"></script></head><body><link rel="stylesheet" type="text/css" href="/static/wap/css/tipmask.css"><link rel="stylesheet" type="text/css" href="/static/wap/css/box_pay.css"><script src="//code.jquery.com/jquery-3.3.1.min.js"></script><style>			.upload{
				width: 100%;
				height: 200px;
				overflow: hidden;
				background-color:transparent;
			}
			.myfile{
			    /*opacity: 0;*/
			    /*width:10px;*/
			    /*display:hidden;*/
			    display:none;
			}
			.myfile1{
			    /*opacity: 0;*/
			    /*width:10px;*/
			    /*display:hidden;*/
			    display:none;
			}
		</style><div id="app"><div class="box"><div class="jun-content"><div class="f_box_addbank"><div class="t_header"><span><img src="/static/wap/images/goback.png" alt="" onClick="javascript:history.back()"></span><span><i>实名认证</i></span></div><div class="f_content"><div style="padding: 1rem;text-align: center;"><?php if($user['rz_status'] == 0): ?><p><img class="img" src="/static/wap/images/status_0.png" alt="" style="width:195px"/></p><?php endif; if($user['rz_status'] == 1): ?><p><img class="img" src="/static/wap/images/status_1.png" alt="" style="width:195px"/></p><?php endif; if($user['rz_status'] == 2): ?><p><img class="img" src="/static/wap/images/status_2.png" alt="" style="width:195px"/></p><?php endif; if($user['rz_status'] == 3): ?><p><img class="img" src="/static/wap/images/status_3.png" alt="" style="width:195px"/></p><?php endif; ?></div><?php if($user['rz_status'] == 1 or $user['rz_status'] == 2): ?><ul><li><label>姓名</label><span><?php echo htmlentities($user['name']); ?></span></li><li><label>身份证号</label><span><?php echo htmlentities($user['idcard']); ?></span></li></ul><div class="upload"><label for="myfile" style="margin-left: 2.5%;width:46%;position:relative;display:inline-block;"><img id="uploadAdd" style="width: 100%;height:100px;border-radius: 7px;" src="<?php echo htmlentities($user['z_id_card']); ?>" alt=""></label><label for="myfile1" style="margin-left: 3%;width:46%;relative;display:inline-block;"><img id="uploadAdd1" style="width:100%;height:100px;border-radius: 7px;" src="<?php echo htmlentities($user['f_id_card']); ?>" alt=""></label></div><!--<div class="sure">--><!--    <button id="sub_btn" type="button" class="el-button el-button--danger">确认 </button>--><!--</div>--><?php else: ?><ul><li><label>姓名</label><span><input type="text" name="name" id="name" value="" placeholder="输入姓名" onfocus="this.placeholder=''" onblur="this.placeholder='输入姓名'"></span></li><li><label>身份证号</label><span><input type="text" name="idcard" id="idcard" value="" placeholder="输入身份证号" onfocus="this.placeholder=''" onblur="this.placeholder='输入身份证号'"></span></li></ul><div class="upload"><label for="myfile" style="margin-left: 2.5%;width:46%"><img id="uploadAdd" style="width: 100%;height:100px;border-radius: 7px;" src="" alt=""><input type="file" name="myfile" id="myfile" class="myfile" onclick="handl(1)"><input type="hidden" id="z_id_card" name="z_id_card"></label><label for="myfile1" style="margin-left: 3%;width:46%"><img id="uploadAdd1" style="width:100%;height:100px;border-radius: 7px;" src="" alt=""><input type="file" name="myfile1" id="myfile1" class="myfile1"  onclick="handl(1)"><input type="hidden" id="f_id_card" name="f_id_card"></label></div><div class="sure"><button id="sub_btn" type="button" class="el-button el-button--danger">确认 </button></div><?php endif; ?></div></div></div><link rel="stylesheet" href="/static/wap/css/tabbar.css"><div class="footer"><div class="one"><a href="/index/index/home"><i></i><span>首页</span></a></div><!--	<div><a href="/index/user/recharge" class="t_span two"><i></i><span>充值</span></a></div>--><div class="two"><a href="/index/index/goods.html?id=1"><i></i><span>交易</span></a></div><div class="three"><a href="/index/user/account"><i></i><span>账户</span></a></div><div class="four"><a href="/index/user/index"><i></i><span>我的</span></a></div></div><script type="text/javascript" src="/static/wap/js/jquery-1.9.1.min.js"></script><script type="text/javascript">$(function () {
    var nav = "user";
    if (nav == "index") {
        $(".one a").addClass("router-link-exact-active");
    }
    // if (nav == "recharge") {
    //     $(".two").addClass("active");
    // }
    if (nav == "goods") {
        $(".two a").addClass("router-link-exact-active");
    }
    if (nav == "account") {
        $(".three a").addClass("router-link-exact-active");
    }
    if (nav == "user") {
        $(".four a").addClass("router-link-exact-active");
    }
})
</script></div></div><div class="tipMask hide"><div class="cont"><p class="title">温馨提示</p><p class="stitle contents"></p><div id="msgBtn"><div class="confirm guanbi">确定</div></div></div></div></body><script type="text/javascript" src="/static/theme/index/js/jquery.js"></script><script>	let myfile = $('#myfile')
	let uoload_add=$('#uploadAdd')
	myfile.parent().css({
		'position': 'relative',
		'display': 'inline-block'
	})
// 	myfile.css({
// 		'position': 'absolute',
// 		'left': '0',
// 		'right': '0',
// 		'top': '0',
// 		'bottom': '0',
// 		'opacity': '0'
// 	})
	/**
	 * @description: 封装fetch
	 * @param {Object} FetchConfig fetch config
	 * @return {Promise} fetch result
	 */
	const requestApi = ({
		url,
		method = 'POST',
		...fetchProps
	}) => {
	    return fetch(url, {
				method,
				...fetchProps
		})
		//返回请求成功的结果
		.then(res => res && res.status === 200 && res.json())
			.catch(err => alert('未知错误'))
			.then(res => res)
		}
		const handleUploadFile = (formData = {}) =>		requestApi({
			url: `/index/plugs/upload`,
			method: 'POST',
			body: formData
		})
	    myfile.change(function() {
		let files = this.files[0]
		let formData = new FormData()
		formData.append('file', files) //这里面的'file'改成你需要的关键字
		console.log(formData);
		handleUploadFile(formData)
			.then(res => {
					console.log(res.url);
					uoload_add.attr('src',res.url)
					$('#z_id_card').val(res.url);
			}).catch(err => alert('出错'))
	    })
	    
	    let myfile1 = $('#myfile1');
	    let uoload_add1=$('#uploadAdd1');
	    myfile1.parent().css({
		'position': 'relative',
		'display': 'inline-block'
    	})
	    myfile1.change(function() {
		let files = this.files[0]
		let formData = new FormData()
		formData.append('file', files) //这里面的'file'改成你需要的关键字
		console.log(formData);
		handleUploadFile(formData)
			.then(res => {
					console.log(res.url);
					uoload_add1.attr('src',res.url)
					$('#f_id_card').val(res.url);
			}).catch(err => alert('出错'))
	    })
</script><script type="text/javascript">    $(function () {
	    let uoload_add=$('#uploadAdd')
		uoload_add.attr('src',"<?php echo $user['rz_status']>0 && $user['rz_status']<3&& $user['z_id_card'] ? htmlentities($user['z_id_card']) : '/static/wap/images/z_idcard.png'; ?>")
		
	    let uoload_add1=$('#uploadAdd1')
		uoload_add1.attr('src',"<?php echo $user['rz_status']>0 && $user['rz_status']<3 && $user['f_id_card'] ? htmlentities($user['f_id_card']) : '/static/wap/images/f_idcard.png'; ?>")
        $("#sub_btn").on("click", function () {
            var name = $("#name").val();
            var idcard = $("#idcard").val();
            var z_id_card = $("#z_id_card").val();
            var f_id_card = $("#f_id_card").val();
            if (name.length < 2) {
                msg("错误", "输入姓名！", 1);
                return false;
            }
            if (idcard.length < 15) {
                msg("错误", "输入身份证号！", 1);
                return false;
            }
            if (z_id_card.length < 1) {
                msg("错误", "上传身份证正面！", 1);
                return false;
            }
            if (f_id_card.length < 1) {
                msg("错误", "上传身份证反面！", 1);
                return false;
            }
            var url = "/index/user/verified";
            $.ajax({
                type : "POST",
                url : url,
                data: {'name':name,'idcard':idcard,'z_id_card':z_id_card,'f_id_card':f_id_card},
                dataType : "json",
                success : function(result){
                    if(result.code == 1){
                        window.location.href = "/index/user/index"
                    }else{
                        msg("提示",result.info,1);
                    }
                }
            });
        })
    })

    function msg(title, content, type, url) {
        $(".contents").html(content);
        if (type == 1) {
            var btn = '<div class="confirm guanbi" onclick="$(\'.tipMask\').hide();">确定</div>';
        }
        else {
            var btn = '<div class="confirm guanbi" onclick="window.location.href=\'' + url + '\'">确定</div>';
        }
        $("#msgBtn").html(btn);
        $(".tipMask").show();
    }
</script></html>