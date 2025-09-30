(() => {
    document.addEventListener('DOMContentLoaded', () => {
        let ts
        let balance
        
        const bonusBalanceTs = 'bonusBalanceTs'
        const bonusBalance = 'bonusBalance'
        const cacheTime = 1000 * 1 * 60
        
        const targetNode = document.querySelector('[data-ajax-load-block="HEADER_TOGGLE_CABINET"]')

        if (
            !targetNode
        ) {
            return
        }

        const div = document.createElement('div')

        const renderBalanceFunc = balance => {
            let nodeHtml
            
            if (targetNode) {
                nodeHtml = `
                    <div class="line-block__item">
                        <div class="header-cabinet fill-dark-parent-all color-dark-parent-all">
                            <a class="header-cabinet__link fill-dark-light-block dark_link avt color-dark-target fill-dark-light-block banner-light-icon-fill banner-light-text flexbox flexbox--direction-column flexbox--align-center" title="Бонусный счёт" href="/personal/personal_bonus/">
                                <i class="svg inline wrapper header__icon banner-light-icon-fill menu-light-icon-fill fill-dark-light-block fill-dark-target fill-dark-target inline " aria-hidden="true">
                                    <svg width="20" height="20">
                                        <use xlink:href="/bitrix/images/saray.loymax/svg/card.svg" width="20" height="20"></use>
                                    </svg>
                                </i>
                                <span class="header-cabinet__name header__icon-name menu-light-text banner-light-text " style="color: red;">${balance}</span>
                            </a>
                        </div>
                    </div>
                `
                div.innerHTML = nodeHtml
                targetNode.parentNode.insertBefore(div.firstElementChild, targetNode)
            }
        }

        ts = localStorage.getItem(bonusBalanceTs)
        
        if (ts) {
            ts = +ts
            const currentTs = Date.now()

            if (currentTs - ts < cacheTime) {
                balance = localStorage.getItem(bonusBalance)
            }
        }

        if (
            balance !== null &&
            balance !== undefined
        ) {
            renderBalanceFunc(balance)
        } else {
            BX.ajax.runAction(
                'saray:loymax.mapi.LoymaxActions.getBalance',
                {
                    data: {},
                },
            ).then(response => {
                if (response.status === 'success') {
                    balance = response.data.balance
                    
                    if (
                        balance !== null &&
                        balance !== undefined
                    ) {
                        ts = Date.now()

                        localStorage.setItem(bonusBalanceTs, ts)
                        localStorage.setItem(bonusBalance, balance)

                        renderBalanceFunc(balance)
                    }
                }
            })
        }
    })
})();
