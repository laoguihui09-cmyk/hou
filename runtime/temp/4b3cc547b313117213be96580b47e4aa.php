<?php /*a:3:{s:73:"/www/wwwroot/wp.amazonhub.site/application/index/view/user/pwd_login.html";i:1675078549;s:72:"/www/wwwroot/wp.amazonhub.site/application/index/view/public/header.html";i:1650557896;s:72:"/www/wwwroot/wp.amazonhub.site/application/index/view/public/footer.html";i:1667183552;}*/ ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no" name="viewport"><meta content="yes" name="apple-mobile-web-app-capable"><meta content="black" name="apple-mobile-web-app-status-bar-style"><meta content="telephone=no" name="format-detection"><meta content="email=no" name="format-detection"><title>设置密码</title><style type="text/css">        html {
            font-size: 35px;
        }
    </style><link rel="stylesheet" type="text/css" href="/static/wap/css/common.css"><script type="text/javascript" src="/bignumber.min.js"></script></head><body><link rel="stylesheet" type="text/css" href="/static/wap/css/tipmask.css"><link rel="stylesheet" type="text/css" href="/static/wap/css/box_pay.css"><div id="app"><div class="box"><div class="jun-content"><div class="f_box_addbank"><div class="t_header"><span><img src="/static/wap/images/goback.png" alt="" onClick="javascript:history.back()"></span><span><i>修改登录密码</i></span></div><div class="f_content"><ul><li><label>原登录密码</label><span><input type="password" name="oldpwd" id="oldpwd" value="" placeholder="输入原登录密码" onfocus="this.placeholder=''" onblur="this.placeholder='输入原登录密码'"></span></li><li><label>新登录密码</label><span><input type="password" name="pwd" id="pwd" value="" placeholder="输入新登录密码" onfocus="this.placeholder=''" onblur="this.placeholder='输入新登录密码'"></span></li><li><label>确认密码</label><span><input type="password" name="pwd2" id="pwd2" value="" placeholder="输入确认密码" onfocus="this.placeholder=''" onblur="this.placeholder='输入确认密码'"></span></li></ul><div class="sure"><button id="sub_btn" type="button" class="el-button el-button--danger">确认 </button></div></div></div></div><link rel="stylesheet" href="/static/wap/css/tabbar.css"><div class="footer"><div class="one"><a href="/index/index/home"><i></i><span>首页</span></a></div><!--	<div><a href="/index/user/recharge" class="t_span two"><i></i><span>充值</span></a></div>--><div class="two"><a href="/index/index/goods.html?id=1"><i></i><span>交易</span></a></div><div class="three"><a href="/index/user/account"><i></i><span>账户</span></a></div><div class="four"><a href="/index/user/index"><i></i><span>我的</span></a></div></div><script type="text/javascript" src="/static/wap/js/jquery-1.9.1.min.js"></script><script type="text/javascript">$(function () {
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
</script></div></div><div class="tipMask hide"><div class="cont"><p class="title">温馨提示</p><p class="stitle contents"></p><div id="msgBtn"><div class="confirm guanbi">确定</div></div></div></div></body><script type="text/javascript" src="/static/theme/index/js/jquery.js"></script><script type="text/javascript">    $(function () {
        $("#sub_btn").on("click", function () {
            var oldpwd = $("#oldpwd").val();
            var pwd = $("#pwd").val();
            var pwd2 = $("#pwd2").val();
            if (oldpwd.length < 6 || oldpwd.length > 16) {
                msg("错误", "请输入6-16个字符的原登录密码！", 1);
                return false;
            }
            if (pwd.length < 6 || pwd.length > 16) {
                msg("错误", "请输入6-16个字符的新登录密码！", 1);
                return false;
            }
            if (pwd2.length < 6 || pwd2.length > 16) {
                msg("错误", "请再次输入6-16个字符的新登录密码！", 1);
                return false;
            }
            if (pwd != pwd2) {
                msg("错误", "两次密码不一致！", 1);
                return false;
            }
            var url = "/index/user/pwd_login";
            $.ajax({
                type : "POST",
                url : url,
                data: {'pwd':pwd,'pwd2':pwd2,'oldpwd':oldpwd},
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