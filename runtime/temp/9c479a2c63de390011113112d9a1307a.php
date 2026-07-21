<?php /*a:3:{s:69:"/www/wwwroot/wp.amazonhub.site/application/index/view/index/home.html";i:1676899073;s:72:"/www/wwwroot/wp.amazonhub.site/application/index/view/public/header.html";i:1650557896;s:72:"/www/wwwroot/wp.amazonhub.site/application/index/view/public/footer.html";i:1667183552;}*/ ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no" name="viewport"><meta content="yes" name="apple-mobile-web-app-capable"><meta content="black" name="apple-mobile-web-app-status-bar-style"><meta content="telephone=no" name="format-detection"><meta content="email=no" name="format-detection"><title>首页</title><style type="text/css">        html {
            font-size: 35px;
        }
    </style><link rel="stylesheet" type="text/css" href="/static/wap/css/common.css"><script type="text/javascript" src="/bignumber.min.js"></script></head><body><link rel="stylesheet" type="text/css" href="/static/theme/index/css/swiper.min.css"/><style type="text/css">    body {
        background: #110e1f;
        overflow: auto;
    }

    span {
        display: inline-block;
    }

    .ad {
        width: 100%;
        margin: 0 auto;
        font-size: 0;
    }

    .swiper-container2 .swiper-slide {
        line-height: 0;
    }

    .swiper-container2 .swiper-slide img {
        width: 100%;
    }

    #d1 {
        position: absolute;
        top: 110px;
        left: 20px;
        background: #fff;
        border-radius: 8px;
        padding: 15px;
        width: 80%;

        z-index: 999999
    }

    .tc1 {
        text-align: center;
        line-height: 35px;
        color: red;
        font-size: 30px;
    }

    .mp {
        line-height: 30px;
        height: 368px;
        overflow-y: scroll;
    }

    .mp img {
        width: 100%;
    }

    .redbox {
        height: 40px;
        margin: 0 auto;
        text-align: center;
        margin-top: 8px;
    }

    .redbox .btn {
        width: 100px;
        margin: 0 auto;
        text-align: center;
        display: block;
        height: 35px;
        line-height: 35px;
        color: #fff;
        border-radius: 31px;
        background: #000
    }
</style><div id="app"><div class="ad"><div class="swiper-container swiper-container2" style="margin: 1% 0 1% 1%;"><div class="swiper-wrapper"><?php if(is_array($banner) || $banner instanceof \think\Collection || $banner instanceof \think\Paginator): $i = 0; $__LIST__ = $banner;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$s): $mod = ($i % 2 );++$i;?><div class="swiper-slide"><a href="<?php echo htmlentities($s['url']); ?>"><img src="<?php echo htmlentities($s['path']); ?>" style="border-radius: 8px;max-width: 99%;max-height: 200px;"/></a></div><?php endforeach; endif; else: echo "" ;endif; ?></div></div></div><div class="home_charge"><a href="/index/user/recharge"><span class="img"></span><span class="txt"><h3>快捷充值</h3><p>银行转账和多种方式选择</p></span></a><a href="/index/index/msg_view?id=2" ><span class="txt" style="margin-left:80%;margin-top: -1.8rem;color: #d5d7d0">				关于我们&nbsp;<span style="color:#a3a5a0;">></span></span></a><a href="/index/index/msg_view?id=3" ><span class="txt" style="margin-left: 80%;margin-top: -.7rem;color: #d5d7d0">				帮助中心&nbsp;<span style="color: #a3a5a0;">></span></span></a></div><span style="font-size: 16px;color: #1d4afc;margin-left: .2rem;height:60px;line-height: 40px">		涨幅榜
	</span><div class="box"><div class="jun-content"><div class="t_box slide"><div class="t_table"><table style="text-align: left; border: none; color: #fff"><tr><th style="border: none">LOGO</th><th style="border: none">名称</th><th style="border: none">最新价</th><th style="border: none">交易状态</th></tr><?php if(is_array($product) || $product instanceof \think\Collection || $product instanceof \think\Paginator): $i = 0; $__LIST__ = $product;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?><tr onclick="window.location.href = '<?php echo url('index/goods'); ?>?id=<?php echo htmlentities($vo['id']); ?>'"><td style="border: none"><img src="<?php echo htmlentities($vo['img']); ?>" data-src="<?php echo htmlentities($vo['img']); ?>" style="width: 80px;height: 80px"></td><td style="border: none"><?php echo htmlentities($vo['title']); ?></td><td style="border: none"><span id="p_<?php echo htmlentities($vo['id']); ?>"></span></td><td style="border: none"><span id="pd_<?php echo htmlentities($vo['id']); ?>"></span></td></tr><?php endforeach; endif; else: echo "" ;endif; ?></table><!--					<div class="t_con_home">--><!--						<?php if(is_array($product) || $product instanceof \think\Collection || $product instanceof \think\Paginator): $i = 0; $__LIST__ = $product;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>--><!--						<div class="item">--><!--							<a href="<?php echo url('index/goods'); ?>?id=<?php echo htmlentities($vo['id']); ?>">--><!--								<div class="img" style="width: 50px">--><!--									<img src="<?php echo htmlentities($vo['img']); ?>" alt="" data-src="<?php echo htmlentities($vo['img']); ?>" lazy="loaded">--><!--								</div>--><!--								<div class="txt">--><!--									<h3><?php echo htmlentities($vo['title']); ?></h3>--><!--									<div class="price"><?php echo htmlentities($vo['Price']); ?></div>--><!--									<div class="status"><span class="t_status" style="background:<?php echo $vo['isclosetime']==1 ? 'gray' : 'red'; ?>;"><?php echo $vo['isclosetime']==1 ? "休市" : "交易中"; ?></span></div>--><!--								</div>--><!--							</a>--><!--						</div>--><!--						<?php endforeach; endif; else: echo "" ;endif; ?>--><!--					</div>--></div></div></div><link rel="stylesheet" href="/static/wap/css/tabbar.css"><div class="footer"><div class="one"><a href="/index/index/home"><i></i><span>首页</span></a></div><!--	<div><a href="/index/user/recharge" class="t_span two"><i></i><span>充值</span></a></div>--><div class="two"><a href="/index/index/goods.html?id=1"><i></i><span>交易</span></a></div><div class="three"><a href="/index/user/account"><i></i><span>账户</span></a></div><div class="four"><a href="/index/user/index"><i></i><span>我的</span></a></div></div><script type="text/javascript" src="/static/wap/js/jquery-1.9.1.min.js"></script><script type="text/javascript">$(function () {
    var nav = "index";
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
</script></div></div><?php if($ater): ?><div id="d1" class="cox xs"><div class="tc"><input type="submit" value="X" class="btn btn1 close" id="sday4" style="position:absolute;right:10px;top:10px;font-size:20px;display:block;width:25px;height:25px;"><div class="tc1"><?php echo htmlentities($ater['title']); ?></div><div class="mp"><?php echo $ater['content']; ?></div></div></div><?php endif; ?><script src="/static/theme/index/js/swiper.min.js"></script><script type="text/javascript">$(function () {
    $("#sday4").click(function () {
        $("#d1").hide();
    })
    var swiper2 = new Swiper('.swiper-container2', {
        loop: true,
        autoplay: {
            delay: 3000
        },
        pagination: {
            el: '.swiper-pagination',
        },
    });
})

function getdt() {
    // $.get('/index/index/product');
    // $.get('/index/index/order');
    $.get('/index/index/ajaxdata', '', function (datajson) {
        var pro = eval('(' + datajson + ')');
        $.each(pro, function (k, v) {
            id = '#' + 'p_' + v.id;
            pdid = '#' + 'pd_' + v.id;
            $(id).html(v.Price); //全部的价格进行变动
            if (v.is_rise == 2) {
                $(id).css('background', 'rgb(255, 1, 5)');
            } else {
                $(id).css('background', 'rgb(38, 168, 72)');
            }
            if (v.is_deal == 0) {
                $(pdid).css('background', 'rgb(58, 142, 230)');
                $(pdid).html("休市");
            } else {
                $(pdid).html("交易中");
            }
        })
    });
}

getdt();
window.setInterval("getdt()", 3000);
</script></body></html>