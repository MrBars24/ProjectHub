import httpRequest from '../router/request';

export const loginUser = async (payload) => {
  const { data } = await httpRequest.post('/api/login', payload);

  return data;
};

export const getLoginUser = async () => {
  const token = Cookies.get('token');
  if (token) {
    const { data } = await httpRequest.get('/api/user');

    return data;
  }

  return false;
};

export const checkClientDomain = async (domain = '') => {
  if (domain != '') {
    const { data } = await httpRequest.post(
      '/api/client/domain/validate/' + domain
    );

    return data;
  } else {
    const { data } = await httpRequest.post('/api/client/domain/validate');

    return data;
  }
};
