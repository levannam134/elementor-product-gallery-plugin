import Swiper from 'swiper';
import { Thumbs } from "swiper/modules";
import 'swiper/css';

const productdetailGallery = () => {
  const thumbs = new Swiper(".thumbs-swiper", {
    spaceBetween: 10,
    slidesPerView: 4,
    watchSlidesProgress: true,
    loop: true
  });

  const main = new Swiper(".main-swiper", {
    modules: [Thumbs],
    spaceBetween: 16,
    loop: true,
    thumbs: {
      swiper: thumbs,
    },
  });
}

export default productdetailGallery;