import { register, bootAll } from './core/boot';

import carousel from './modules/carousel';
import tabs from './modules/tabs';
import sideTabs from './modules/side-tabs';
import gallery from './modules/gallery';
import gameTip from './modules/game-tip';
import scroller from './modules/scroller';
import ticker from './modules/ticker';
import headerScroll from './modules/header-scroll';
import tagFilter from './modules/tag-filter';
import heroVideo from './modules/hero-video';
import toast from './modules/toast';
import resendCooldown from './modules/resend-cooldown';

register('carousel', carousel);
register('tabs', tabs);
register('side-tabs', sideTabs);
register('gallery', gallery);
register('game-tip', gameTip);
register('scroller', scroller);
register('ticker', ticker);
register('header-scroll', headerScroll);
register('tag-filter', tagFilter);
register('hero-video', heroVideo);
register('toast', toast);
register('resend-cooldown', resendCooldown);

document.addEventListener('DOMContentLoaded', () => bootAll());
